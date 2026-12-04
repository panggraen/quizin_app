<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminLeaderboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_search_view_and_toggle_leaderboard_visibility(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $player = User::factory()->create([
            'name' => 'Rani Leader',
            'email' => 'rani@example.test',
        ]);
        $otherPlayer = User::factory()->create([
            'name' => 'Budi Player',
            'email' => 'budi@example.test',
        ]);
        $playerId = $this->userId($player);

        $this->addStats($player, 250);
        $this->addStats($otherPlayer, 100);

        $this->actingAs($admin, 'web')
            ->get(route('admin.leaderboard.index', [
                'search' => 'rani@example.test',
                'visibility' => 'visible',
            ]))
            ->assertOk()
            ->assertSee('Rani Leader')
            ->assertDontSee('Budi Player');

        $this->get(route('admin.leaderboard.show', $playerId))
            ->assertOk()
            ->assertSee('250');

        $this->patch(route('admin.leaderboard.visibility', [
            'user' => $playerId,
            'search' => 'rani@example.test',
            'visibility' => 'visible',
        ]))
            ->assertRedirect(route('admin.leaderboard.index', [
                'search' => 'rani@example.test',
                'visibility' => 'visible',
            ]));

        $this->assertDatabaseHas('users', [
            'id' => $playerId,
            'leaderboard_visible' => false,
        ]);
        $this->assertDatabaseHas('user_stats', [
            'user_id' => $playerId,
            'total_xp' => 250,
        ]);
    }

    public function test_hidden_users_are_removed_from_public_ranks_and_counts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $visiblePlayer = User::factory()->create();
        $hiddenPlayer = User::factory()->create([
            'leaderboard_visible' => false,
        ]);

        $this->addStats($admin, 10);
        $this->addStats($visiblePlayer, 200);
        $this->addStats($hiddenPlayer, 900);

        Sanctum::actingAs($admin);

        $this->getJson('/api/leaderboard')
            ->assertOk()
            ->assertJsonPath('data.total_users', 2)
            ->assertJsonPath(
                'data.leaderboard.0.user_id',
                $this->userId($visiblePlayer)
            )
            ->assertJsonMissing([
                'user_id' => $this->userId($hiddenPlayer),
            ]);

        Sanctum::actingAs($hiddenPlayer);

        $hiddenPlayerResponse = $this->getJson('/api/leaderboard')
            ->assertOk()
            ->assertJsonPath('data.my_rank', null)
            ->assertJsonPath('data.my_stats.is_visible', false);

        $listedUserIds = array_column(
            $hiddenPlayerResponse->json('data.leaderboard'),
            'user_id'
        );
        $this->assertNotContains($this->userId($hiddenPlayer), $listedUserIds);
    }

    public function test_leaderboard_returns_each_users_active_character(): void
    {
        $viewer = User::factory()->create();
        $higherRankedPlayer = User::factory()->create();
        $viewerCharacterId = $this->createCharacter('viewer-character');
        $playerCharacterId = $this->createCharacter('player-character');

        $this->addStats($viewer, 100);
        $this->addStats($higherRankedPlayer, 200);
        DB::table('user_stats')
            ->where('user_id', $this->userId($viewer))
            ->update(['active_character_id' => $viewerCharacterId]);
        DB::table('user_stats')
            ->where('user_id', $this->userId($higherRankedPlayer))
            ->update(['active_character_id' => $playerCharacterId]);

        Sanctum::actingAs($viewer);

        $this->getJson('/api/leaderboard')
            ->assertOk()
            ->assertJsonPath(
                'data.leaderboard.0.character_id',
                $playerCharacterId
            )
            ->assertJsonPath(
                'data.leaderboard.1.character_id',
                $viewerCharacterId
            );
    }

    public function test_api_login_initializes_stats_for_existing_users_without_them(): void
    {
        $user = User::factory()->create();

        $this->assertDatabaseMissing('user_stats', [
            'user_id' => $this->userId($user),
        ]);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk();

        $this->assertDatabaseHas('user_stats', [
            'user_id' => $this->userId($user),
            'total_xp' => 0,
            'level' => 1,
            'coin_balance' => 0,
        ]);
    }

    public function test_admin_created_user_has_stats_and_can_be_deleted_before_progress(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'web')
            ->post(route('admin.users.store'), [
                'name' => 'Admin-created user',
                'email' => 'new-user@example.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'user',
                'email_verified' => true,
            ])
            ->assertRedirect(route('admin.users.index'));

        $userId = (int) DB::table('users')
            ->where('email', 'new-user@example.test')
            ->value('id');

        $this->assertDatabaseHas('user_stats', [
            'user_id' => $userId,
            'total_xp' => 0,
            'level' => 1,
            'coin_balance' => 0,
        ]);

        $this->delete(route('admin.users.destroy', $userId))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $userId]);
        $this->assertDatabaseMissing('user_stats', ['user_id' => $userId]);
    }

    public function test_non_admin_cannot_open_admin_leaderboard(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user, 'web')
            ->get(route('admin.leaderboard.index'))
            ->assertForbidden();
    }

    private function addStats(User $user, int $xp): void
    {
        DB::table('user_stats')->insert([
            'user_id' => $this->userId($user),
            'total_xp' => $xp,
            'level' => intdiv($xp, 100) + 1,
            'coin_balance' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createCharacter(string $slug): int
    {
        return (int) DB::table('characters')->insertGetId([
            'name' => $slug,
            'slug' => $slug,
            'image_path' => "characters/$slug.png",
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function userId(User $user): int
    {
        return (int) $user->getKey();
    }
}

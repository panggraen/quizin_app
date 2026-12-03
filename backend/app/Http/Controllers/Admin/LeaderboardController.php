<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'visibility' => ['nullable', Rule::in(['all', 'visible', 'hidden'])],
        ]);

        $search = trim($filters['search'] ?? '');
        $visibility = $filters['visibility'] ?? 'all';

        $higherRankedUsers = DB::table('user_stats as higher_stats')
            ->join(
                'users as higher_users',
                'higher_users.id',
                '=',
                'higher_stats.user_id'
            )
            ->where('higher_users.leaderboard_visible', true)
            ->whereColumn('higher_stats.total_xp', '>', 'stats.total_xp')
            ->selectRaw('COUNT(*) + 1');

        $entriesQuery = DB::table('users')
            ->leftJoin('user_stats as stats', 'stats.user_id', '=', 'users.id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.leaderboard_visible',
                'users.created_at',
                'stats.total_xp',
                'stats.level'
            )
            ->selectSub($higherRankedUsers, 'rank');

        if ($search !== '') {
            $entriesQuery->where(function ($query) use ($search) {
                $query->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%");

                if (ctype_digit($search)) {
                    $query->orWhere('users.id', (int) $search);
                }
            });
        }

        if ($visibility !== 'all') {
            $entriesQuery->where(
                'users.leaderboard_visible',
                $visibility === 'visible'
            );
        }

        $entries = $entriesQuery
            ->orderByDesc('users.leaderboard_visible')
            ->orderByDesc('stats.total_xp')
            ->orderBy('users.id')
            ->paginate(15)
            ->withQueryString();

        $visibleParticipants = DB::table('users')
            ->join('user_stats', 'user_stats.user_id', '=', 'users.id')
            ->where('users.leaderboard_visible', true)
            ->count();

        $hiddenUsers = DB::table('users')
            ->where('leaderboard_visible', false)
            ->count();

        $highestXp = DB::table('users')
            ->join('user_stats', 'user_stats.user_id', '=', 'users.id')
            ->where('users.leaderboard_visible', true)
            ->max('user_stats.total_xp') ?? 0;

        $usersWithoutStats = DB::table('users')
            ->leftJoin('user_stats', 'user_stats.user_id', '=', 'users.id')
            ->whereNull('user_stats.user_id')
            ->count();

        $weekStart = CarbonImmutable::now('Asia/Jakarta')
            ->startOfWeek()
            ->toDateString();

        $activeThisWeek = DB::table('user_daily_checkins')
            ->where('checkin_date', '>=', $weekStart)
            ->distinct()
            ->count('user_id');

        return view('admin.leaderboard.index', compact(
            'entries',
            'search',
            'visibility',
            'visibleParticipants',
            'hiddenUsers',
            'highestXp',
            'usersWithoutStats',
            'activeThisWeek'
        ));
    }

    public function show(int $user): View
    {
        $entry = DB::table('users')
            ->leftJoin('user_stats as stats', 'stats.user_id', '=', 'users.id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.role',
                'users.leaderboard_visible',
                'users.created_at',
                'stats.total_xp',
                'stats.level',
                'stats.coin_balance',
                'stats.active_character_id'
            )
            ->where('users.id', $user)
            ->firstOrFail();

        $activity = [
            'completed_materials' => DB::table('user_material_progress')
                ->where('user_id', $user)
                ->where('is_completed', true)
                ->count(),
            'completed_modules' => DB::table('user_module_progress')
                ->where('user_id', $user)
                ->whereNotNull('first_completed_at')
                ->count(),
            'completed_attempts' => DB::table('quiz_attempts')
                ->where('user_id', $user)
                ->where('status', 'completed')
                ->count(),
            'checkins' => DB::table('user_daily_checkins')
                ->where('user_id', $user)
                ->count(),
            'badges' => DB::table('user_badges')
                ->where('user_id', $user)
                ->count(),
        ];

        return view('admin.leaderboard.show', compact('entry', 'activity'));
    }

    public function toggleVisibility(Request $request, int $user): RedirectResponse
    {
        $entry = DB::table('users')
            ->where('id', $user)
            ->firstOrFail();

        $visible = ! (bool) $entry->leaderboard_visible;

        DB::table('users')
            ->where('id', $user)
            ->update([
                'leaderboard_visible' => $visible,
                'updated_at' => now(),
            ]);

        $filters = array_filter(
            $request->only(['search', 'visibility', 'page']),
            fn ($value) => $value !== null && $value !== ''
        );

        return redirect()
            ->route('admin.leaderboard.index', $filters)
            ->with(
                'success',
                $visible
                    ? 'Pengguna ditampilkan kembali di leaderboard.'
                    : 'Pengguna disembunyikan dari leaderboard.'
            );
    }
}

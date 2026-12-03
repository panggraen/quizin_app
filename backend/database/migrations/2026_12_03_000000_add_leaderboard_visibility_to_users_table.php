<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('leaderboard_visible')->default(true);
        });

        DB::table('users as users')
            ->leftJoin('user_stats as stats', 'stats.user_id', '=', 'users.id')
            ->whereNull('stats.user_id')
            ->select('users.id as id')
            ->orderBy('users.id')
            ->chunkById(100, function ($users) {
                $now = now();
                $stats = [];

                foreach ($users as $user) {
                    $stats[] = [
                        'user_id' => $user->id,
                        'total_xp' => 0,
                        'level' => 1,
                        'coin_balance' => 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                DB::table('user_stats')->insert($stats);
            }, 'users.id', 'id');
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('leaderboard_visible');
        });
    }
};

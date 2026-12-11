<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DailyCheckin;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DailyStreakController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $timezone = 'Asia/Jakarta';

        $today = CarbonImmutable::today($timezone);

        $checkedDates = DailyCheckin::where(
            'user_id',
            $request->user()->id
        )
            ->orderBy('checkin_date')
            ->pluck('checkin_date')
            ->map(function ($date) {
                return CarbonImmutable::parse($date)->toDateString();
            })
            ->unique()
            ->values();

        $checkedDateSet = $checkedDates->flip();

        // Streak tetap aktif jika check-in terakhir dilakukan hari ini
        // atau kemarin.
        if ($checkedDateSet->has($today->toDateString())) {
            $streakDate = $today;
        } elseif ($checkedDateSet->has(
            $today->subDay()->toDateString()
        )) {
            $streakDate = $today->subDay();
        } else {
            $streakDate = null;
        }

        $currentStreak = 0;

        while (
            $streakDate !== null &&
            $checkedDateSet->has($streakDate->toDateString())
        ) {
            $currentStreak++;
            $streakDate = $streakDate->subDay();
        }

        return response()->json([
            'current_streak' => $currentStreak,
            'today' => $today->toDateString(),
            'checked_dates' => $checkedDates,
        ]);
    }
}

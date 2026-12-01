<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\UserStat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialProgressController extends Controller
{
    private function findPublishedMaterial(int $material): Material
    {
        return Material::query()
            ->where('is_published', true)
            ->whereHas('subject', function ($query) {
                $query->where('is_active', true)
                    ->whereHas('category', function ($query) {
                        $query->where('is_active', true);
                    });
            })
            ->findOrFail($material);
    }

    public function show(Request $request, int $material): JsonResponse
    {
        $materialData = $this->findPublishedMaterial($material);

        $progress = DB::table('user_material_progress')
            ->where('user_id', $request->user()->id)
            ->where('material_id', $materialData->id)
            ->first();

        return response()->json([
            'material_id' => $materialData->id,
            'is_completed' => (bool) ($progress?->is_completed ?? false),
            'completed_at' => $progress?->completed_at,
        ]);
    }

    public function complete(Request $request, int $material): JsonResponse
    {
        $materialData = $this->findPublishedMaterial($material);
        $userId = $request->user()->id;

        // Gunakan zona waktu Asia/Jakarta untuk tanggal Daily Check-in.
        $now = now('Asia/Jakarta');
        $checkinDate = $now->toDateString();

        $result = DB::transaction(function () use (
            $userId,
            $materialData,
            $now,
            $checkinDate
        ) {
            UserStat::firstOrCreate(
                ['user_id' => $userId],
                [
                    'total_xp' => 0,
                    'level' => 1,
                    'coin_balance' => 0,
                ]
            );

            $stat = UserStat::where('user_id', $userId)
                ->lockForUpdate()
                ->firstOrFail();

            $progress = DB::table('user_material_progress')
                ->where('user_id', $userId)
                ->where('material_id', $materialData->id)
                ->lockForUpdate()
                ->first();

            if ($progress && $progress->is_completed) {
                return [
                    'already_completed' => true,
                    'xp_awarded' => 0,
                    'coins_awarded' => 0,
                    'check_in_recorded' => false,
                ];
            }

            if ($progress) {
                DB::table('user_material_progress')
                    ->where('user_id', $userId)
                    ->where('material_id', $materialData->id)
                    ->update([
                        'is_completed' => true,
                        'completed_at' => $now,
                        'updated_at' => $now,
                    ]);
            } else {
                DB::table('user_material_progress')->insert([
                    'user_id' => $userId,
                    'material_id' => $materialData->id,
                    'is_completed' => true,
                    'completed_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $stat->total_xp += 10;
            $stat->coin_balance += 5;
            $stat->save();

            // Catat Daily Check-in hanya jika belum ada check-in hari ini.
            // Unique index user_id + checkin_date mencegah duplikasi.
            $checkInRecorded = DB::table('daily_checkins')
                ->insertOrIgnore([
                    'user_id' => $userId,
                    'checkin_date' => $checkinDate,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]) === 1;

            return [
                'already_completed' => false,
                'xp_awarded' => 10,
                'coins_awarded' => 5,
                'check_in_recorded' => $checkInRecorded,
            ];
        });

        $stat = UserStat::where('user_id', $userId)->firstOrFail();

        $progress = DB::table('user_material_progress')
            ->where('user_id', $userId)
            ->where('material_id', $materialData->id)
            ->first();

        return response()->json([
            'message' => $result['already_completed']
                ? 'Materi sudah pernah diselesaikan'
                : 'Materi berhasil diselesaikan',
            'data' => [
                'material_id' => $materialData->id,
                'is_completed' => (bool) $progress->is_completed,
                'completed_at' => $progress->completed_at,
                'already_completed' => $result['already_completed'],
                'xp_awarded' => $result['xp_awarded'],
                'coins_awarded' => $result['coins_awarded'],
                'total_xp' => $stat->total_xp,
                'coin_balance' => $stat->coin_balance,
                'level' => $stat->level,
                'check_in_recorded' => $result['check_in_recorded'],
                'check_in_date' => $checkinDate,
            ],
        ]);
    }
}

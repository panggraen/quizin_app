<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
 feature/crud-admin
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        $stats = DB::table('user_stats')
            ->where('user_id', $user->id)
            ->first();

        if (!$stats) {
            return response()->json([
                'message' => 'Statistik pengguna tidak ditemukan.',
            ], 409);
        }

        // Jumlah materi yang diselesaikan.
        $completedMaterials = DB::table('user_material_progress')
            ->where('user_id', $user->id)
            ->where('is_completed', true)
            ->count();

        // Modul unik yang sudah selesai.
        $completedModules = DB::table('user_module_progress')
            ->where('user_id', $user->id)
            ->whereNotNull('first_completed_at')
            ->count();

        // Jumlah sesi kuis selesai, termasuk pengulangan.
        $completedAttempts = DB::table('quiz_attempts')
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        // Jumlah badge pengguna.
        $earnedBadges = DB::table('user_badges')
            ->where('user_id', $user->id)
            ->count();

        // Karakter aktif.
        $activeCharacter = null;

        if ($stats->active_character_id !== null) {
            $activeCharacter = DB::table('characters')
                ->where('id', $stats->active_character_id)
                ->select('id', 'name', 'image_path')
                ->first();
        }

        $totalXp = (int) $stats->total_xp;
        $xpInLevel = $totalXp % 100;

        return response()->json([
            'message' => 'Profil pengguna berhasil diambil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'stats' => [
                    'total_xp' => $totalXp,
                    'level' => (int) $stats->level,
                    'coin_balance' => (int) $stats->coin_balance,
                    'xp_in_current_level' => $xpInLevel,
                    'xp_to_next_level' => 100 - $xpInLevel,
                ],
                'learning_progress' => [
                    'completed_materials' => $completedMaterials,
                    'completed_modules' => $completedModules,
                    'completed_quiz_attempts' => $completedAttempts,
                    'earned_badges' => $earnedBadges,
                ],
                'active_character' => $activeCharacter,
            ],
        ]);
    }

public function update(Request $request): JsonResponse
{
    // Validasi nama pengguna.
    $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'min:2',
            'max:100',
        ],
    ]);

    $user = $request->user();

    // Hanya memperbarui nama, bukan statistik.
    $user->update([
        'name' => $validated['name'],
    ]);

    return response()->json([
        'message' => 'Nama profil berhasil diperbarui.',
        'data' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ],
    ]);
}

}
=======

class ProfileController extends Controller
{
    /**
     * Mengambil profil dan statistik pengguna.
     */
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();
        $stats = $user->stats;

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'stats' => [
                    'total_xp' => (int) ($stats?->total_xp ?? 0),
                    'coin_balance' => (int) ($stats?->coin_balance ?? 0),
                    'level' => (int) ($stats?->level ?? 1),
                    'active_character_id' => (int) ($stats?->active_character_id ?? 0),
                ],
                'materials_completed' => $user->materialProgress()
                    ->where('is_completed', true)
                    ->count(),
                'modules_completed' => $user->moduleProgress()
                    ->whereNotNull('first_completed_at')
                    ->count(),
            ],
        ]);
    }

    /**
     * Mengambil riwayat materi dan kuis pengguna.
     */
    public function progress(Request $request): JsonResponse
    {
        $user = $request->user();
        $stats = $user->stats;

        // Riwayat materi selesai.
        $materials = $user->materialProgress()
            ->with('material.subject.category')
            ->where('is_completed', true)
            ->get()
            ->map(function ($item) {
                $material = $item->material;

                if (!$material) {
                    return null;
                }

                $subject = $material->subject;
                $category = $subject?->category;

                return [
                    'title' => $material->title,
                    'subtitle' => implode('-', array_filter([
                        $category?->name,
                        $subject?->name,
                        $material->title,
                    ])),
                    'type' => 'material',

                    // ID untuk navigasi Flutter.
                    'material_id' => (int) $material->id,
                    'subject_id' => (int) $subject?->id,
                    'category_id' => (int) $category?->id,

                    'created_at' => ($item->completed_at ?? $item->updated_at)?->toISOString(),
                ];
            })
            ->filter()
            ->values();

        // Riwayat kuis selesai.
        $quizzes = $user->moduleProgress()
            ->with('quizModule.subject.category')
            ->whereNotNull('first_completed_at')
            ->get()
            ->map(function ($item) {
                $module = $item->quizModule;

                if (!$module) {
                    return null;
                }

                $subject = $module->subject;
                $category = $subject?->category;
                $moduleNumber = $module->module_number ?? '';

                return [
                    'title' => 'Kuis',
                    'subtitle' => implode('-', array_filter([
                        $category?->name,
                        $subject?->name,
                    ])) . ' · Modul ' . $moduleNumber,
                    'type' => 'quiz',

                    // ID untuk membuka pembahasan kuis.
                    'attempt_id' => (int) $item->first_completed_attempt_id,

                    'created_at' => ($item->first_completed_at ?? $item->updated_at)?->toISOString(),
                ];
            })
            ->filter()
            ->values();

        // Gabungkan dan urutkan berdasarkan aktivitas terbaru.
        $items = $materials
            ->concat($quizzes)
            ->sortByDesc('created_at')
            ->values();

        return response()->json([
            'total_xp' => (int) ($stats?->total_xp ?? 0),
            'total_coins' => (int) ($stats?->coin_balance ?? 0),
            'items' => $items,
            'badges' => [],
        ]);
    }
}
 development

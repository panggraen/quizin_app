<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $materials = DB::table('user_material_progress as progress')
            ->join('materials as material', 'material.id', '=', 'progress.material_id')
            ->join('subjects as subject', 'subject.id', '=', 'material.subject_id')
            ->join('categories as category', 'category.id', '=', 'subject.category_id')
            ->where('progress.user_id', $userId)
            ->where('progress.is_completed', true)
            ->select(
                'material.id as material_id',
                'material.title',
                'subject.id as subject_id',
                'subject.name as subject_name',
                'category.id as category_id',
                'category.name as category_name',
                'progress.completed_at'
            )
            ->get()
            ->map(fn ($item) => [
                'type' => 'material',
                'title' => $item->title,
                'subtitle' => $item->category_name . '-' . $item->subject_name . '-' . $item->title,
                'material_id' => (int) $item->material_id,
                'subject_id' => (int) $item->subject_id,
                'category_id' => (int) $item->category_id,
                'created_at' => $item->completed_at,
            ]);

        $quizzes = DB::table('quiz_attempts as attempt')
            ->join('quiz_modules as module', 'module.id', '=', 'attempt.quiz_module_id')
            ->join('materials as material', 'material.id', '=', 'module.material_id')
            ->join('subjects as subject', 'subject.id', '=', 'material.subject_id')
            ->join('categories as category', 'category.id', '=', 'subject.category_id')
            ->where('attempt.user_id', $userId)
            ->where('attempt.status', 'completed')
            ->select(
                'attempt.id as attempt_id',
                'attempt.score',
                'attempt.completed_at',
                'module.title as module_title',
                'subject.name as subject_name',
                'category.name as category_name'
            )
            ->get()
            ->map(fn ($item) => [
                'type' => 'quiz',
                'title' => $item->module_title,
                'subtitle' => $item->category_name . '-' . $item->subject_name
                    . ' · ' . $item->module_title . ' · ' . (int) $item->score . '%',
                'attempt_id' => (int) $item->attempt_id,
                'created_at' => $item->completed_at,
            ]);

        return response()->json([
            'message' => 'Riwayat belajar berhasil diambil.',
            'data' => [
                'items' => $materials->concat($quizzes)
                    ->sortByDesc('created_at')
                    ->values(),
            ],
        ]);
    }
}

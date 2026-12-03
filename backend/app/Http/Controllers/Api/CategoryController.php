<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->addSelect([
                'materials_total' => DB::table('materials as m')
                    ->join('subjects as s', 's.id', '=', 'm.subject_id')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('s.category_id', 'categories.id')
                    ->where('s.is_active', true)
                    ->where('m.is_published', true),
                'quizzes_total' => DB::table('quiz_modules as qm')
                    ->join('materials as m', 'm.id', '=', 'qm.material_id')
                    ->join('subjects as s', 's.id', '=', 'm.subject_id')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('s.category_id', 'categories.id')
                    ->where('s.is_active', true)
                    ->where('m.is_published', true)
                    ->where('qm.is_published', true),
            ])
            ->get();

        return response()->json([
            'message' => 'Daftar kategori berhasil diambil',
            'data' => $categories,
        ]);
    }
}

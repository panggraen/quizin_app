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
            ->withCount([
                'subjects as subjects_total' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->addSelect([
                'materials_total' => DB::table('materials')
                    ->join('subjects', 'subjects.id', '=', 'materials.subject_id')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('subjects.category_id', 'categories.id')
                    ->where('subjects.is_active', true)
                    ->where('materials.is_published', true),
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json([
            'message' => 'Daftar kategori berhasil diambil',
            'data' => $categories,
        ]);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MaterialController extends Controller
{
    public function index(): JsonResponse
    {
        $materials = $this->publishedMaterials()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json([
            'message' => 'Daftar materi berhasil diambil',
            'data' => $materials,
        ]);
    }

    public function bySubject(int $subject): JsonResponse
    {
        $subjectData = Subject::query()
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->findOrFail($subject);

        $materials = $this->publishedMaterials()
            ->where('subject_id', $subjectData->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json([
            'message' => 'Daftar materi bidang berhasil diambil',
            'subject' => $subjectData,
            'data' => $materials,
        ]);
    }

    public function show(int $material): JsonResponse
    {
        $materialData = $this->publishedMaterials()
            ->with('subject.category')
            ->where('materials.id', $material)
            ->firstOrFail();

        return response()->json([
            'message' => 'Detail materi berhasil diambil',
            'data' => $materialData,
        ]);
    }

    private function publishedMaterials()
    {
        $query = Material::query()
            ->select([
                'materials.id',
                'materials.subject_id',
                'materials.title',
                'materials.slug',
                'materials.content',
                'materials.summary',
                'materials.sort_order',
                'materials.is_published',
                'materials.published_at',
            ])
            ->where('materials.is_published', true)
            ->whereHas('subject', function ($query) {
                $query->where('is_active', true)
                    ->whereHas('category', function ($query) {
                        $query->where('is_active', true);
                    });
            });

        $userId = Auth::guard('sanctum')->id();

        if ($userId) {
            $query->addSelect([
                'is_completed' => DB::table('user_material_progress')
                    ->select('is_completed')
                    ->whereColumn(
                        'user_material_progress.material_id',
                        'materials.id'
                    )
                    ->where('user_material_progress.user_id', $userId)
                    ->limit(1),
            ]);
        } else {
            $query->selectRaw('0 as is_completed');
        }

        return $query;
    }
}

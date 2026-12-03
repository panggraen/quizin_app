<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use stdClass;

class MaterialController extends Controller
{
    public function index(): View
    {
        return $this->materialPage();
    }

    public function create(): View
    {
        return $this->materialPage(true);
    }

    public function store(Request $request): RedirectResponse
    {
        $material = $this->validatedData($request);
        $material['published_at'] = $material['is_published'] ? now() : null;
        $material['created_at'] = now();
        $material['updated_at'] = now();

        DB::table('materials')->insert($material);

        return redirect()
            ->route('admin.materials.index')
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(int $material): View
    {
        $editingMaterial = DB::table('materials')
            ->where('id', $material)
            ->firstOrFail();

        return $this->materialPage(true, $editingMaterial);
    }

    public function update(Request $request, int $material): RedirectResponse
    {
        $editingMaterial = DB::table('materials')
            ->where('id', $material)
            ->firstOrFail();

        $data = $this->validatedData($request, $material);
        $data['published_at'] = $data['is_published']
            ? ($editingMaterial->published_at ?? now())
            : null;
        $data['updated_at'] = now();

        DB::transaction(function () use ($material, $data) {
            DB::table('materials')
                ->where('id', $material)
                ->update($data);

            DB::table('quiz_modules')
                ->where('material_id', $material)
                ->update([
                    'subject_id' => $data['subject_id'],
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('admin.materials.index')
            ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(int $material): RedirectResponse
    {
        DB::table('materials')->where('id', $material)->firstOrFail();

        if (
            DB::table('quiz_modules')->where('material_id', $material)->exists() ||
            DB::table('user_material_progress')->where('material_id', $material)->exists()
        ) {
            return redirect()
                ->route('admin.materials.index')
                ->with(
                    'error',
                    'Materi tidak dapat dihapus karena sudah memiliki modul kuis atau progres pengguna.'
                );
        }

        DB::table('materials')->where('id', $material)->delete();

        return redirect()
            ->route('admin.materials.index')
            ->with('success', 'Materi berhasil dihapus.');
    }

    private function materialPage(
        bool $showForm = false,
        ?stdClass $editingMaterial = null
    ): View {
        $materials = DB::table('materials')
            ->join('subjects', 'subjects.id', '=', 'materials.subject_id')
            ->join('categories', 'categories.id', '=', 'subjects.category_id')
            ->select(
                'materials.*',
                'subjects.name as subject_name',
                'categories.name as category_name'
            )
            ->orderBy('categories.sort_order')
            ->orderBy('subjects.sort_order')
            ->orderBy('materials.sort_order')
            ->orderBy('materials.id')
            ->get();

        $moduleCounts = DB::table('quiz_modules')
            ->select('material_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('material_id')
            ->pluck('total', 'material_id');

        foreach ($materials as $material) {
            $material->modules_count = (int) (
                $moduleCounts[$material->id] ?? 0
            );
        }

        $subjects = DB::table('subjects')
            ->join('categories', 'categories.id', '=', 'subjects.category_id')
            ->select(
                'subjects.id',
                'subjects.name',
                'categories.name as category_name'
            )
            ->orderBy('categories.sort_order')
            ->orderBy('subjects.sort_order')
            ->orderBy('subjects.name')
            ->get();

        return view('admin.materials.index', compact(
            'materials',
            'subjects',
            'showForm',
            'editingMaterial'
        ));
    }

    private function validatedData(Request $request, ?int $materialId = null): array
    {
        $subjectId = $request->input('subject_id');
        $slugRule = Rule::unique('materials', 'slug')
            ->where('subject_id', $subjectId);

        if ($materialId !== null) {
            $slugRule->ignore($materialId);
        }

        return $request->validate([
            'subject_id' => [
                'required',
                'integer',
                Rule::exists('subjects', 'id'),
            ],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:220', 'alpha_dash', $slugRule],
            'content' => ['required', 'string'],
            'summary' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_published' => ['required', 'boolean'],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use stdClass;

class SubjectController extends Controller
{
    public function index(): View
    {
        return $this->subjectPage();
    }

    public function create(): View
    {
        return $this->subjectPage(true);
    }

    public function store(Request $request): RedirectResponse
    {
        $subject = $this->validatedData($request);
        $subject['created_at'] = now();
        $subject['updated_at'] = now();

        DB::table('subjects')->insert($subject);

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Bidang berhasil ditambahkan.');
    }

    public function edit(int $subject): View
    {
        $editingSubject = DB::table('subjects')
            ->where('id', $subject)
            ->firstOrFail();

        return $this->subjectPage(true, $editingSubject);
    }

    public function update(Request $request, int $subject): RedirectResponse
    {
        $data = $this->validatedData($request, $subject);
        $data['updated_at'] = now();

        DB::table('subjects')
            ->where('id', $subject)
            ->update($data);

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Bidang berhasil diperbarui.');
    }

    public function destroy(int $subject): RedirectResponse
    {
        DB::table('subjects')->where('id', $subject)->firstOrFail();

        if (DB::table('materials')->where('subject_id', $subject)->exists()) {
            return redirect()
                ->route('admin.subjects.index')
                ->with(
                    'error',
                    'Bidang tidak dapat dihapus karena masih memiliki materi.'
                );
        }

        DB::table('subjects')->where('id', $subject)->delete();

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Bidang berhasil dihapus.');
    }

    private function subjectPage(
        bool $showForm = false,
        ?stdClass $editingSubject = null
    ): View {
        $subjects = DB::table('subjects')
            ->join('categories', 'categories.id', '=', 'subjects.category_id')
            ->select('subjects.*', 'categories.name as category_name')
            ->orderBy('categories.sort_order')
            ->orderBy('subjects.sort_order')
            ->orderBy('subjects.id')
            ->get();

        $materialCounts = DB::table('materials')
            ->select('subject_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('subject_id')
            ->pluck('total', 'subject_id');

        foreach ($subjects as $subject) {
            $subject->materials_count = (int) (
                $materialCounts[$subject->id] ?? 0
            );
        }

        $categories = DB::table('categories')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.subjects.index', compact(
            'subjects',
            'categories',
            'showForm',
            'editingSubject'
        ));
    }

    private function validatedData(Request $request, ?int $subjectId = null): array
    {
        $categoryId = $request->input('category_id');
        $slugRule = Rule::unique('subjects', 'slug')
            ->where('category_id', $categoryId);

        if ($subjectId !== null) {
            $slugRule->ignore($subjectId);
        }

        return $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id'),
            ],
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', $slugRule],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use stdClass;

class QuizModuleController extends Controller
{
    public function index(): View
    {
        return $this->quizModulePage();
    }

    public function create(): View
    {
        return $this->quizModulePage(true);
    }

    public function store(Request $request): RedirectResponse
    {
        $quizModule = $this->validatedData($request);
        $quizModule['published_at'] = $quizModule['is_published'] ? now() : null;
        $quizModule['created_at'] = now();
        $quizModule['updated_at'] = now();

        DB::table('quiz_modules')->insert($quizModule);

        return redirect()
            ->route('admin.quiz-modules.index')
            ->with('success', 'Modul kuis berhasil ditambahkan.');
    }

    public function edit(int $quizModule): View
    {
        $editingQuizModule = DB::table('quiz_modules')
            ->where('id', $quizModule)
            ->firstOrFail();

        return $this->quizModulePage(true, $editingQuizModule);
    }

    public function update(Request $request, int $quizModule): RedirectResponse
    {
        $editingQuizModule = DB::table('quiz_modules')
            ->where('id', $quizModule)
            ->firstOrFail();

        $data = $this->validatedData($request, $quizModule);
        $data['published_at'] = $data['is_published']
            ? ($editingQuizModule->published_at ?? now())
            : null;
        $data['updated_at'] = now();

        DB::table('quiz_modules')
            ->where('id', $quizModule)
            ->update($data);

        return redirect()
            ->route('admin.quiz-modules.index')
            ->with('success', 'Modul kuis berhasil diperbarui.');
    }

    public function destroy(int $quizModule): RedirectResponse
    {
        DB::table('quiz_modules')->where('id', $quizModule)->firstOrFail();

        if (
            DB::table('questions')->where('quiz_module_id', $quizModule)->exists() ||
            DB::table('quiz_attempts')->where('quiz_module_id', $quizModule)->exists() ||
            DB::table('user_module_progress')->where('quiz_module_id', $quizModule)->exists()
        ) {
            return redirect()
                ->route('admin.quiz-modules.index')
                ->with(
                    'error',
                    'Modul kuis tidak dapat dihapus karena sudah memiliki soal, percobaan, atau progres pengguna.'
                );
        }

        DB::table('quiz_modules')->where('id', $quizModule)->delete();

        return redirect()
            ->route('admin.quiz-modules.index')
            ->with('success', 'Modul kuis berhasil dihapus.');
    }

    private function quizModulePage(
        bool $showForm = false,
        ?stdClass $editingQuizModule = null
    ): View {
        $quizModules = DB::table('quiz_modules')
            ->join('materials', 'materials.id', '=', 'quiz_modules.material_id')
            ->join('subjects', 'subjects.id', '=', 'materials.subject_id')
            ->join('categories', 'categories.id', '=', 'subjects.category_id')
            ->select(
                'quiz_modules.*',
                'materials.title as material_title',
                'subjects.name as subject_name',
                'categories.name as category_name'
            )
            ->orderBy('categories.sort_order')
            ->orderBy('subjects.sort_order')
            ->orderBy('materials.sort_order')
            ->orderBy('quiz_modules.module_number')
            ->orderBy('quiz_modules.id')
            ->get();

        $questionCounts = DB::table('questions')
            ->select('quiz_module_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('quiz_module_id')
            ->pluck('total', 'quiz_module_id');

        foreach ($quizModules as $quizModule) {
            $quizModule->questions_count = (int) (
                $questionCounts[$quizModule->id] ?? 0
            );
        }

        $materials = DB::table('materials')
            ->join('subjects', 'subjects.id', '=', 'materials.subject_id')
            ->join('categories', 'categories.id', '=', 'subjects.category_id')
            ->select(
                'materials.id',
                'materials.title',
                'materials.subject_id',
                'subjects.name as subject_name',
                'categories.name as category_name'
            )
            ->orderBy('categories.sort_order')
            ->orderBy('subjects.sort_order')
            ->orderBy('materials.sort_order')
            ->orderBy('materials.title')
            ->get();

        return view('admin.quiz-modules.index', compact(
            'quizModules',
            'materials',
            'showForm',
            'editingQuizModule'
        ));
    }

    private function validatedData(Request $request, ?int $quizModuleId = null): array
    {
        $materialId = $request->input('material_id');
        $moduleNumberRule = Rule::unique('quiz_modules', 'module_number')
            ->where('material_id', $materialId);

        if ($quizModuleId !== null) {
            $moduleNumberRule->ignore($quizModuleId);
        }

        $data = $request->validate([
            'subject_id' => [
                'required',
                'integer',
                Rule::exists('subjects', 'id'),
            ],
            'material_id' => [
                'required',
                'integer',
                Rule::exists('materials', 'id'),
            ],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'module_number' => [
                'required',
                'integer',
                'min:1',
                $moduleNumberRule,
            ],
            'is_published' => ['required', 'boolean'],
        ]);

        $materialMatchesSubject = DB::table('materials')
            ->where('id', $data['material_id'])
            ->where('subject_id', $data['subject_id'])
            ->exists();

        if (!$materialMatchesSubject) {
            throw ValidationException::withMessages([
                'subject_id' => 'Bidang harus sesuai dengan materi yang dipilih.',
            ]);
        }

        return $data;
    }
}

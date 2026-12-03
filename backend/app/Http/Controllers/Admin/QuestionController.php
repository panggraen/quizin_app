<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use stdClass;

class QuestionController extends Controller
{
    private const OPTION_LABELS = ['A', 'B', 'C', 'D'];

    public function index(): View
    {
        return $this->questionPage();
    }

    public function create(): View
    {
        return $this->questionPage(true);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->saveQuestion($this->validatedData($request));

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Soal kuis berhasil ditambahkan.');
    }

    public function edit(int $question): View
    {
        $editingQuestion = DB::table('questions')
            ->where('id', $question)
            ->firstOrFail();

        return $this->questionPage(true, $editingQuestion);
    }

    public function update(Request $request, int $question): RedirectResponse
    {
        DB::table('questions')->where('id', $question)->firstOrFail();

        if ($this->hasAnswers($question)) {
            return redirect()
                ->route('admin.questions.edit', $question)
                ->with(
                    'error',
                    'Soal tidak dapat diubah karena sudah pernah dijawab.'
                );
        }

        $this->saveQuestion($this->validatedData($request, $question), $question);

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Soal kuis berhasil diperbarui.');
    }

    public function destroy(int $question): RedirectResponse
    {
        DB::table('questions')->where('id', $question)->firstOrFail();

        if ($this->hasAnswers($question)) {
            return redirect()
                ->route('admin.questions.index')
                ->with(
                    'error',
                    'Soal tidak dapat dihapus karena sudah pernah dijawab.'
                );
        }

        DB::transaction(function () use ($question) {
            DB::table('question_options')
                ->where('question_id', $question)
                ->delete();

            DB::table('questions')
                ->where('id', $question)
                ->delete();
        });

        return redirect()
            ->route('admin.questions.index')
            ->with('success', 'Soal kuis berhasil dihapus.');
    }

    private function questionPage(
        bool $showForm = false,
        ?stdClass $editingQuestion = null
    ): View {
        $questions = DB::table('questions')
            ->join(
                'quiz_modules',
                'quiz_modules.id',
                '=',
                'questions.quiz_module_id'
            )
            ->join('materials', 'materials.id', '=', 'quiz_modules.material_id')
            ->join('subjects', 'subjects.id', '=', 'materials.subject_id')
            ->join('categories', 'categories.id', '=', 'subjects.category_id')
            ->select(
                'questions.*',
                'quiz_modules.title as module_title',
                'quiz_modules.module_number',
                'materials.title as material_title',
                'subjects.name as subject_name',
                'categories.name as category_name'
            )
            ->orderBy('categories.sort_order')
            ->orderBy('subjects.sort_order')
            ->orderBy('materials.sort_order')
            ->orderBy('quiz_modules.module_number')
            ->orderBy('questions.sort_order')
            ->orderBy('questions.id')
            ->get();

        $questionIds = $questions->pluck('id');
        $optionsByQuestion = $questionIds->isEmpty()
            ? collect()
            : DB::table('question_options')
                ->whereIn('question_id', $questionIds)
                ->orderBy('option_label')
                ->get()
                ->groupBy('question_id');

        $answerCounts = $questionIds->isEmpty()
            ? collect()
            : DB::table('quiz_attempt_answers')
                ->whereIn('question_id', $questionIds)
                ->select('question_id')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('question_id')
                ->pluck('total', 'question_id');

        foreach ($questions as $question) {
            $questionOptions = $optionsByQuestion->get($question->id, collect());
            $correctOption = $questionOptions->first(
                fn ($option) => (bool) $option->is_correct
            );
            $question->options_list = $questionOptions;
            $question->correct_option = $correctOption?->option_label;
            $question->answers_count = (int) ($answerCounts[$question->id] ?? 0);
        }

        $quizModules = DB::table('quiz_modules')
            ->join('materials', 'materials.id', '=', 'quiz_modules.material_id')
            ->join('subjects', 'subjects.id', '=', 'materials.subject_id')
            ->join('categories', 'categories.id', '=', 'subjects.category_id')
            ->select(
                'quiz_modules.id',
                'quiz_modules.title',
                'quiz_modules.module_number',
                'materials.title as material_title',
                'subjects.name as subject_name',
                'categories.name as category_name'
            )
            ->orderBy('categories.sort_order')
            ->orderBy('subjects.sort_order')
            ->orderBy('materials.sort_order')
            ->orderBy('quiz_modules.module_number')
            ->get();

        $editingOptions = collect();
        $correctOption = null;
        $editingQuestionHasAnswers = false;

        if ($editingQuestion) {
            $editingOptions = DB::table('question_options')
                ->where('question_id', $editingQuestion->id)
                ->get()
                ->keyBy('option_label');

            $correctOption = $editingOptions->first(
                fn ($option) => (bool) $option->is_correct
            )?->option_label;
            $editingQuestionHasAnswers = $this->hasAnswers($editingQuestion->id);
        }

        return view('admin.questions.index', compact(
            'questions',
            'quizModules',
            'showForm',
            'editingQuestion',
            'editingOptions',
            'correctOption',
            'editingQuestionHasAnswers'
        ));
    }

    private function validatedData(Request $request, ?int $questionId = null): array
    {
        $moduleId = $request->input('quiz_module_id');
        $sortOrderRule = Rule::unique('questions', 'sort_order')
            ->where('quiz_module_id', $moduleId);

        if ($questionId !== null) {
            $sortOrderRule->ignore($questionId);
        }

        $optionRules = [];

        foreach (self::OPTION_LABELS as $label) {
            $optionRules["options.$label"] = ['required', 'string'];
        }

        return $request->validate([
            'quiz_module_id' => [
                'required',
                'integer',
                Rule::exists('quiz_modules', 'id'),
            ],
            'question_text' => ['required', 'string'],
            'explanation' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:1', $sortOrderRule],
            'options' => ['required', 'array', 'size:4'],
            ...$optionRules,
            'correct_option' => ['required', Rule::in(self::OPTION_LABELS)],
        ]);
    }

    private function saveQuestion(array $data, ?int $questionId = null): int
    {
        return DB::transaction(function () use ($data, $questionId) {
            $options = $data['options'];
            $correctOption = $data['correct_option'];
            unset($data['options'], $data['correct_option']);

            $now = now();
            $data['updated_at'] = $now;

            if ($questionId === null) {
                $data['created_at'] = $now;
                $questionId = (int) DB::table('questions')->insertGetId($data);
            } else {
                DB::table('question_options')
                    ->where('question_id', $questionId)
                    ->delete();

                DB::table('questions')
                    ->where('id', $questionId)
                    ->update($data);
            }

            foreach (self::OPTION_LABELS as $label) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $label,
                    'option_text' => $options[$label],
                    'is_correct' => $label === $correctOption,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            return $questionId;
        });
    }

    private function hasAnswers(int $questionId): bool
    {
        return DB::table('quiz_attempt_answers')
            ->where('question_id', $questionId)
            ->exists();
    }
}

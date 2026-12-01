<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CoinTransaction;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\QuizModule;
use App\Models\UserMaterialProgress;
use App\Models\UserModuleProgress;
use App\Models\UserStat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    private const REWARD_XP = 20;
    private const REWARD_COINS = 10;

    /**
     * GET /api/subjects/{id}/modules
     */
    public function modules(int $id)
    {
        $subject = \App\Models\Subject::with('category')->find($id);

        if (
            !$subject ||
            !$subject->is_active ||
            !$subject->category ||
            !$subject->category->is_active
        ) {
            return response()->json([
                'message' => 'Mata pelajaran tidak ditemukan.',
            ], 404);
        }

        $userId = auth()->id();

        $modules = QuizModule::where('subject_id', $id)
            ->where('is_published', true)
            ->orderBy('module_number')
            ->get();

        $publishedMaterialIds = \App\Models\Material::where('subject_id', $id)
            ->where('is_published', true)
            ->pluck('id');

        $completedMaterialIds = UserMaterialProgress::where('user_id', $userId)
            ->where('is_completed', true)
            ->whereIn('material_id', $publishedMaterialIds)
            ->pluck('material_id');

        $allMaterialsCompleted = $publishedMaterialIds->isNotEmpty()
            && $publishedMaterialIds->diff($completedMaterialIds)->isEmpty();

        $progress = UserModuleProgress::where('user_id', $userId)
            ->whereIn('quiz_module_id', $modules->pluck('id'))
            ->get()
            ->keyBy('quiz_module_id');

        $data = $modules->map(function ($module) use (
            $progress,
            $allMaterialsCompleted
        ) {
            $moduleProgress = $progress->get($module->id);

            $previousModule = QuizModule::where('subject_id', $module->subject_id)
                ->where('module_number', '<', $module->module_number)
                ->where('is_published', true)
                ->orderByDesc('module_number')
                ->first();

            $previousCompleted = !$previousModule ||
                UserModuleProgress::where('user_id', auth()->id())
                    ->where('quiz_module_id', $previousModule->id)
                    ->whereNotNull('first_completed_at')
                    ->exists();

            $materialsRequirementMet = $module->module_number === 1
                || $allMaterialsCompleted;

            $status = $moduleProgress?->first_completed_at
                ? 'completed'
                : (
                    $materialsRequirementMet && $previousCompleted
                        ? 'available'
                        : 'locked'
                );

            return [
                'id' => $module->id,
                'subject_id' => $module->subject_id,
                'material_id' => $module->material_id ?? 0,
                'module_number' => $module->module_number,
                'title' => $module->title,
                'status' => $status,
                'best_score' => $moduleProgress?->best_score,
            ];
        });

        return response()->json([
            'message' => 'Daftar modul berhasil diambil.',
            'data' => $data,
        ]);
    }

    /**
     * POST /api/modules/{id}/attempts
     */
    public function startAttempt(int $id)
    {
        $module = QuizModule::where('id', $id)
            ->where('is_published', true)
            ->first();

        if (!$module) {
            return response()->json([
                'message' => 'Modul kuis tidak ditemukan.',
            ], 404);
        }

        $subject = \App\Models\Subject::with('category')
            ->find($module->subject_id);

        if (
            !$subject ||
            !$subject->is_active ||
            !$subject->category ||
            !$subject->category->is_active
        ) {
            return response()->json([
                'message' => 'Mata pelajaran tidak tersedia.',
            ], 404);
        }

        $publishedMaterialIds = \App\Models\Material::where(
            'subject_id',
            $module->subject_id
        )->where('is_published', true)->pluck('id');

        $completedMaterialIds = UserMaterialProgress::where(
            'user_id',
            auth()->id()
        )->where('is_completed', true)
            ->whereIn('material_id', $publishedMaterialIds)
            ->pluck('material_id');

        if ($module->module_number !== 1) {
            if (
                $publishedMaterialIds->isEmpty() ||
                $publishedMaterialIds->diff($completedMaterialIds)->isNotEmpty()
            ) {
                return response()->json([
                    'message' => 'Selesaikan seluruh materi terbit sebelum membuka kuis.',
                ], 403);
            }
        }

        $previousModule = QuizModule::where('subject_id', $module->subject_id)
            ->where('module_number', '<', $module->module_number)
            ->where('is_published', true)
            ->orderByDesc('module_number')
            ->first();

        if (
            $previousModule &&
            !UserModuleProgress::where('user_id', auth()->id())
                ->where('quiz_module_id', $previousModule->id)
                ->whereNotNull('first_completed_at')
                ->exists()
        ) {
            return response()->json([
                'message' => 'Selesaikan modul sebelumnya terlebih dahulu.',
            ], 403);
        }

        $questions = $module->questions()
            ->with(['options' => function ($query) {
                $query->orderBy('option_label');
            }])
            ->orderBy('sort_order')
            ->get();

        if ($questions->isEmpty()) {
            return response()->json([
                'message' => 'Modul ini belum memiliki soal.',
            ], 422);
        }

        $hasIncompleteQuestion = $questions->contains(function ($question) {
            return $question->options->count() !== 4;
        });

        if ($hasIncompleteQuestion) {
            return response()->json([
                'message' => 'Beberapa soal belum memiliki 4 pilihan jawaban.',
            ], 422);
        }

        $attempt = DB::transaction(function () use ($module, $questions) {
            QuizAttempt::where('user_id', auth()->id())
                ->where('quiz_module_id', $module->id)
                ->where('status', 'in_progress')
                ->update(['status' => 'abandoned']);

            return QuizAttempt::create([
                'user_id' => auth()->id(),
                'quiz_module_id' => $module->id,
                'status' => 'in_progress',
                'total_questions' => $questions->count(),
                'correct_answers' => 0,
                'score' => null,
                'started_at' => now(),
            ]);
        });

        return response()->json([
            'message' => 'Kuis berhasil dimulai.',
            'data' => [
                'attempt_id' => $attempt->id,
                'questions' => $questions->values()->map(
                    function ($question, $index) {
                        return [
                            'id' => $question->id,
                            'number' => $index + 1,
                            'text' => $question->question_text,
                            'options' => $question->options->map(
                                function ($option) {
                                    return [
                                        'id' => $option->id,
                                        'label' => $option->option_label,
                                        'text' => $option->option_text,
                                    ];
                                }
                            )->values(),
                        ];
                    }
                ),
            ],
        ]);
    }

    /**
     * POST /api/attempts/{id}/answers
     */
    public function submitAnswer(Request $request, int $id)
    {
        $validated = $request->validate([
            'question_id' => ['required', 'integer', 'exists:questions,id'],
            'option_id' => ['required', 'integer', 'exists:question_options,id'],
        ]);

        $attempt = QuizAttempt::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$attempt) {
            return response()->json([
                'message' => 'Percobaan kuis tidak ditemukan.',
            ], 404);
        }

        if ($attempt->status !== 'in_progress') {
            return response()->json([
                'message' => 'Percobaan kuis sudah tidak aktif.',
            ], 422);
        }

        $question = Question::where('id', $validated['question_id'])
            ->where('quiz_module_id', $attempt->quiz_module_id)
            ->with('options')
            ->first();

        if (!$question) {
            return response()->json([
                'message' => 'Soal bukan bagian dari percobaan ini.',
            ], 422);
        }

        $option = QuestionOption::where('id', $validated['option_id'])
            ->where('question_id', $question->id)
            ->first();

        if (!$option) {
            return response()->json([
                'message' => 'Pilihan jawaban tidak valid.',
            ], 422);
        }

        if (QuizAttemptAnswer::where('quiz_attempt_id', $attempt->id)
            ->where('question_id', $question->id)
            ->exists()) {
            return response()->json([
                'message' => 'Soal ini sudah dijawab.',
            ], 422);
        }

        $correctOption = $question->options->firstWhere('is_correct', true);

        $answer = QuizAttemptAnswer::create([
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $question->id,
            'question_option_id' => $option->id,
            'is_correct' => (bool) $option->is_correct,
            'answered_at' => now(),
        ]);

        $explanationData = json_decode($question->explanation ?? '', true);

        $reasons = is_array($explanationData)
            ? ($explanationData['reasons'] ?? [])
            : [];

        $summary = is_array($explanationData)
            ? ($explanationData['summary'] ?? '')
            : ($question->explanation ?? '');

        return response()->json([
            'message' => 'Jawaban berhasil dinilai.',
            'data' => [
                'is_correct' => (bool) $answer->is_correct,
                'correct_option_id' => $correctOption?->id ?? 0,
                'explanation' => $summary,
                'chosen_explanation' => $reasons[$option->option_label] ?? '',
            ],
        ]);
    }

    /**
     * POST /api/attempts/{id}/finish
     */
    
    public function finish(int $id)
    {
        $now = now('Asia/Jakarta');
        $checkinDate = $now->toDateString();

        $result = DB::transaction(function () use ($id, $now, $checkinDate) {
            $userId = auth()->id();

            $attempt = QuizAttempt::where('id', $id)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            if (!$attempt) {
                return [
                    'error' => 'Percobaan kuis tidak ditemukan.',
                    'status' => 404,
                ];
            }

            if ($attempt->status === 'completed') {
                $progress = UserModuleProgress::where('user_id', $userId)
                    ->where('quiz_module_id', $attempt->quiz_module_id)
                    ->first();

                $firstCompletion = $progress &&
                    (int) $progress->first_completed_attempt_id === (int) $attempt->id;

                return [
                    'data' => [
                        'attempt_id' => $attempt->id,
                        'correct_count' => $attempt->correct_answers,
                        'total_questions' => $attempt->total_questions,
                        'score_percent' => (int) $attempt->score,
                        'xp_awarded' => $firstCompletion ? self::REWARD_XP : 0,
                        'coins_awarded' => $firstCompletion ? self::REWARD_COINS : 0,
                        'reward_given' => (bool) $firstCompletion,
                        'check_in_recorded' => false,
                        'check_in_date' => $checkinDate,
                    ],
                ];
            }

            if ($attempt->status !== 'in_progress') {
                return [
                    'error' => 'Percobaan kuis sudah tidak aktif.',
                    'status' => 422,
                ];
            }

            $answers = QuizAttemptAnswer::where(
                'quiz_attempt_id',
                $attempt->id
            )->get();

            if ($answers->count() !== $attempt->total_questions) {
                return [
                    'error' => 'Jawab semua soal sebelum menyelesaikan kuis.',
                    'status' => 422,
                ];
            }

            $correct = $answers->where('is_correct', true)->count();
            $total = $attempt->total_questions;
            $score = $total > 0 ? (int) round($correct * 100 / $total) : 0;

            $attempt->update([
                'status' => 'completed',
                'correct_answers' => $correct,
                'score' => $score,
                'completed_at' => $now,
            ]);

            $progress = UserModuleProgress::firstOrCreate(
                [
                    'user_id' => $userId,
                    'quiz_module_id' => $attempt->quiz_module_id,
                ],
                [
                    'best_score' => 0,
                    'attempt_count' => 0,
                    'xp_awarded' => 0,
                    'coins_awarded' => 0,
                ]
            );

            $progress = UserModuleProgress::where('id', $progress->id)
                ->lockForUpdate()
                ->first();

            $firstCompletion = $progress->first_completed_at === null;

            $progress->attempt_count += 1;
            $progress->best_score = max($progress->best_score, $score);
            $progress->last_completed_at = $now;

            $xpAwarded = 0;
            $coinsAwarded = 0;

            if ($firstCompletion) {
                $xpAwarded = self::REWARD_XP;
                $coinsAwarded = self::REWARD_COINS;

                $progress->first_completed_attempt_id = $attempt->id;
                $progress->first_completed_at = $now;
                $progress->xp_awarded = self::REWARD_XP;
                $progress->coins_awarded = self::REWARD_COINS;

                $stats = UserStat::firstOrCreate(
                    ['user_id' => $userId],
                    [
                        'total_xp' => 0,
                        'level' => 1,
                        'coin_balance' => 0,
                    ]
                );

                $stats = UserStat::where('user_id', $userId)
                    ->lockForUpdate()
                    ->first();

                $stats->total_xp += self::REWARD_XP;
                $stats->coin_balance += self::REWARD_COINS;
                $stats->level = intdiv($stats->total_xp, 100) + 1;
                $stats->save();

                CoinTransaction::create([
                    'user_id' => $userId,
                    'type' => 'quiz_reward',
                    'amount' => self::REWARD_COINS,
                    'balance_after' => $stats->coin_balance,
                    'quiz_attempt_id' => $attempt->id,
                    'description' => 'Hadiah penyelesaian kuis pertama kali',
                ]);
            }

            $progress->save();

            // Catat check-in setelah kuis berhasil diselesaikan.
            // Tidak bergantung pada apakah pengguna memperoleh reward.
            $checkInRecorded = DB::table('daily_checkins')
                ->insertOrIgnore([
                    'user_id' => $userId,
                    'checkin_date' => $checkinDate,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]) === 1;

            return [
                'data' => [
                    'attempt_id' => $attempt->id,
                    'correct_count' => $correct,
                    'total_questions' => $total,
                    'score_percent' => $score,
                    'xp_awarded' => $xpAwarded,
                    'coins_awarded' => $coinsAwarded,
                    'reward_given' => $firstCompletion,
                    'check_in_recorded' => $checkInRecorded,
                    'check_in_date' => $checkinDate,
                ],
            ];
        });

        if (isset($result['error'])) {
            return response()->json([
                'message' => $result['error'],
            ], $result['status']);
        }

        return response()->json([
            'message' => 'Kuis berhasil diselesaikan.',
            'data' => $result['data'],
        ]);
    }

    /**
     * GET /api/attempts/{id}/review
     */
    public function review(int $id)
    {
        $attempt = QuizAttempt::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'completed')
            ->with([
                'answers.question.options',
                'answers.selectedOption',
            ])
            ->first();

        if (!$attempt) {
            return response()->json([
                'message' => 'Pembahasan tidak ditemukan atau kuis belum selesai.',
            ], 404);
        }

        $data = $attempt->answers
            ->sortBy(fn ($answer) => $answer->question->sort_order)
            ->values()
            ->map(function ($answer, $index) {
                $question = $answer->question;
                $chosenOption = $answer->selectedOption;
                $correctOption = $question->options
                    ->firstWhere('is_correct', true);

                $explanationData = json_decode(
                    $question->explanation ?? '',
                    true
                );

                $reasons = is_array($explanationData)
                    ? ($explanationData['reasons'] ?? [])
                    : [];

                $summary = is_array($explanationData)
                    ? ($explanationData['summary'] ?? '')
                    : ($question->explanation ?? '');

                return [
                    'number' => $index + 1,
                    'question' => $question->question_text,
                    'user_answer' => $chosenOption?->option_text ?? '',
                    'correct_answer' => $correctOption?->option_text ?? '',
                    'is_correct' => (bool) $answer->is_correct,
                    'explanation' => $summary,
                    'options' => $question->options
                        ->sortBy('option_label')
                        ->values()
                        ->map(function ($option) use ($chosenOption, $reasons) {
                            return [
                                'label' => $option->option_label,
                                'text' => $option->option_text,
                                'is_correct' => (bool) $option->is_correct,
                                'is_chosen' => $chosenOption &&
                                    $chosenOption->id === $option->id,
                                'reason' => $reasons[$option->option_label] ?? '',
                            ];
                        }),
                ];
            });

        return response()->json([
            'message' => 'Pembahasan berhasil diambil.',
            'data' => $data,
        ]);
    }
}

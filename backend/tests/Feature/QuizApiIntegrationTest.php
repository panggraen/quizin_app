<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class QuizApiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_flutter_quiz_contract_reads_and_writes_database_progress(): void
    {
        $this->seed();

        $user = User::factory()->create();
        DB::table('user_stats')->insert([
            'user_id' => $user->id,
            'total_xp' => 0,
            'level' => 1,
            'coin_balance' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Sanctum::actingAs($user);

        $materialId = DB::table('materials')
            ->where('slug', 'pengenalan-sel')
            ->value('id');
        $moduleId = DB::table('quiz_modules')
            ->where('material_id', $materialId)
            ->where('module_number', 1)
            ->value('id');

        $this->getJson("/api/materials/$materialId/quiz-modules")
            ->assertOk()
            ->assertJsonPath('data.modules.0.is_unlocked', true);

        $attempt = $this->postJson("/api/quiz-modules/$moduleId/start")
            ->assertOk();
        $attemptId = $attempt->json('data.attempt_id');

        foreach ($attempt->json('data.questions') as $question) {
            $correctOptionId = DB::table('question_options')
                ->where('question_id', $question['id'])
                ->where('is_correct', true)
                ->value('id');

            $this->postJson("/api/quiz-attempts/$attemptId/answers", [
                'question_id' => $question['id'],
                'question_option_id' => $correctOptionId,
            ])
                ->assertOk()
                ->assertJsonMissingPath('data.correct_option')
                ->assertJsonMissingPath('data.explanation');
        }

        $this->getJson("/api/quiz-attempts/$attemptId/result")
            ->assertOk()
            ->assertJsonPath('data.correct_answers', 5)
            ->assertJsonPath('data.score', 100);

        $review = $this->getJson("/api/quiz-attempts/$attemptId/review")
            ->assertOk()
            ->assertJsonPath('data.questions.0.correct_option.text', 'Unit terkecil penyusun makhluk hidup');

        $firstQuestion = $review->json('data.questions.0');
        $options = $firstQuestion['options'];
        $chosenOptions = array_values(array_filter(
            $options,
            fn ($option) => $option['is_chosen']
        ));

        $this->assertCount(4, $options);
        $this->assertCount(
            1,
            array_filter($options, fn ($option) => $option['is_correct'])
        );
        $this->assertCount(1, $chosenOptions);
        $this->assertSame(
            (int) $firstQuestion['selected_option']['id'],
            $chosenOptions[0]['id']
        );

        $this->getJson('/api/progress')
            ->assertOk()
            ->assertJsonPath('data.items.0.type', 'quiz')
            ->assertJsonPath('data.items.0.attempt_id', $attemptId);

        foreach ([3, 2] as $correctAnswers) {
            $attempt = $this->postJson("/api/quiz-modules/$moduleId/start")
                ->assertOk();
            $lowScoreAttemptId = $attempt->json('data.attempt_id');

            foreach ($attempt->json('data.questions') as $index => $question) {
                $option = DB::table('question_options')
                    ->where('question_id', $question['id'])
                    ->where('is_correct', $index < $correctAnswers)
                    ->value('id');

                $this->postJson("/api/quiz-attempts/$lowScoreAttemptId/answers", [
                    'question_id' => $question['id'],
                    'question_option_id' => $option,
                ])->assertOk();
            }

            $review = $this->getJson(
                "/api/quiz-attempts/$lowScoreAttemptId/review"
            );

            if ($correctAnswers === 3) {
                $review->assertOk()->assertJsonPath('data.score', 60);
            } else {
                $review->assertForbidden()
                    ->assertJsonPath(
                        'message',
                        'Pembahasan tersedia jika nilai minimal 60%.'
                    );
            }
        }
    }
}

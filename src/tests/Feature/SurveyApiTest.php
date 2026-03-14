<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Survey;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SurveyApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_single_choice_requires_exactly_one_option(): void
    {
        [$respondent, $survey, $single, $multiple, $text] = $this->createPublishedSurvey();

        $response = $this->withHeaders($this->authHeaders($respondent))
            ->postJson("/api/surveys/{$survey->id}/responses", [
                'answers' => [
                    [
                        'question_id' => $single->id,
                        'option_ids' => [],
                    ],
                    [
                        'question_id' => $multiple->id,
                        'option_ids' => $multiple->options->pluck('id')->take(1)->all(),
                    ],
                    [
                        'question_id' => $text->id,
                        'text_answer' => 'Нужна более подробная инструкция.',
                    ],
                ],
            ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors('answers');
    }

    public function test_multiple_choice_requires_at_least_one_option(): void
    {
        [$respondent, $survey, $single, $multiple, $text] = $this->createPublishedSurvey();

        $response = $this->withHeaders($this->authHeaders($respondent))
            ->postJson("/api/surveys/{$survey->id}/responses", [
                'answers' => [
                    [
                        'question_id' => $single->id,
                        'option_ids' => [$single->options->first()->id],
                    ],
                    [
                        'question_id' => $multiple->id,
                        'option_ids' => [],
                    ],
                    [
                        'question_id' => $text->id,
                        'text_answer' => 'Текстовый ответ',
                    ],
                ],
            ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors('answers');
    }

    public function test_text_question_requires_non_empty_text(): void
    {
        [$respondent, $survey, $single, $multiple, $text] = $this->createPublishedSurvey();

        $response = $this->withHeaders($this->authHeaders($respondent))
            ->postJson("/api/surveys/{$survey->id}/responses", [
                'answers' => [
                    [
                        'question_id' => $single->id,
                        'option_ids' => [$single->options->first()->id],
                    ],
                    [
                        'question_id' => $multiple->id,
                        'option_ids' => $multiple->options->pluck('id')->take(2)->all(),
                    ],
                    [
                        'question_id' => $text->id,
                        'text_answer' => '',
                    ],
                ],
            ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors('answers');
    }

    public function test_user_cannot_submit_same_survey_twice(): void
    {
        [$respondent, $survey, $single, $multiple, $text] = $this->createPublishedSurvey();

        $payload = [
            'answers' => [
                [
                    'question_id' => $single->id,
                    'option_ids' => [$single->options->first()->id],
                ],
                [
                    'question_id' => $multiple->id,
                    'option_ids' => $multiple->options->pluck('id')->take(2)->all(),
                ],
                [
                    'question_id' => $text->id,
                    'text_answer' => 'Первый и единственный проход.',
                ],
            ],
        ];

        $headers = $this->authHeaders($respondent);

        $this->withHeaders($headers)
            ->postJson("/api/surveys/{$survey->id}/responses", $payload)
            ->assertCreated();

        $this->withHeaders($headers)
            ->postJson("/api/surveys/{$survey->id}/responses", $payload)
            ->assertStatus(409);
    }

    public function test_published_survey_cannot_be_updated(): void
    {
        $author = User::factory()->create();
        $survey = Survey::factory()->published()->create([
            'author_id' => $author->id,
        ]);

        $response = $this->withHeaders($this->authHeaders($author))
            ->putJson("/api/surveys/{$survey->id}", [
                'title' => 'Новый заголовок',
                'description' => 'Изменение после публикации запрещено.',
            ]);

        $response->assertStatus(409);
    }

    /**
     * @return array{0: User, 1: Survey, 2: Question, 3: Question, 4: Question}
     */
    private function createPublishedSurvey(): array
    {
        $author = User::factory()->create();
        $respondent = User::factory()->create();

        $survey = Survey::factory()->published()->create([
            'author_id' => $author->id,
        ]);

        $single = Question::factory()->create([
            'survey_id' => $survey->id,
            'type' => 'single_choice',
            'position' => 1,
        ]);

        QuestionOption::factory()->create([
            'question_id' => $single->id,
            'position' => 1,
        ]);

        QuestionOption::factory()->create([
            'question_id' => $single->id,
            'position' => 2,
        ]);

        $single->load('options');

        $multiple = Question::factory()->create([
            'survey_id' => $survey->id,
            'type' => 'multiple_choice',
            'position' => 2,
        ]);

        QuestionOption::factory()->create([
            'question_id' => $multiple->id,
            'position' => 1,
        ]);

        QuestionOption::factory()->create([
            'question_id' => $multiple->id,
            'position' => 2,
        ]);

        QuestionOption::factory()->create([
            'question_id' => $multiple->id,
            'position' => 3,
        ]);

        $multiple->load('options');

        $text = Question::factory()->create([
            'survey_id' => $survey->id,
            'type' => 'text',
            'position' => 3,
        ]);

        return [$respondent, $survey, $single, $multiple, $text];
    }

    /**
     * @return array<string, string>
     */
    private function authHeaders(User $user): array
    {
        $token = app(JwtService::class)->issueToken($user);

        return [
            'Authorization' => 'Bearer '.$token,
            'Accept' => 'application/json',
        ];
    }
}

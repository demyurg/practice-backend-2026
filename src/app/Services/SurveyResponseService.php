<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class SurveyResponseService
{
    public function surveyForTaking(Survey $survey): Survey
    {
        if ($survey->status === 'draft') {
            throw new ConflictHttpException('Опрос ещё не опубликован.');
        }

        if ($survey->status === 'closed') {
            throw new ConflictHttpException('Опрос закрыт и больше не принимает ответы.');
        }

        return $survey;
    }

    public function submit(Survey $survey, User $user, array $answersPayload): SurveyResponse
    {
        $this->surveyForTaking($survey);

        if (SurveyResponse::query()
            ->where('survey_id', $survey->id)
            ->where('respondent_id', $user->id)
            ->exists()) {
            throw new ConflictHttpException('Пользователь уже проходил этот опрос.');
        }

        $questions = $survey->questions->keyBy('id');
        $answersByQuestion = collect($answersPayload)->keyBy('question_id');

        $this->ensureRequiredQuestionsAnswered($questions, $answersByQuestion);

        return DB::transaction(function () use ($survey, $user, $answersByQuestion, $questions) {
            $response = SurveyResponse::query()->create([
                'survey_id' => $survey->id,
                'respondent_id' => $user->id,
                'submitted_at' => now(),
            ]);

            foreach ($answersByQuestion as $questionId => $rawAnswer) {
                $question = $questions->get($questionId);

                if (! $question) {
                    throw ValidationException::withMessages([
                        'answers' => ['В ответах есть вопрос, который не принадлежит этому опросу.'],
                    ]);
                }

                $this->storeQuestionAnswer($response, $question, $rawAnswer);
            }

            return $response->refresh();
        });
    }

    private function ensureRequiredQuestionsAnswered(Collection $questions, Collection $answersByQuestion): void
    {
        $missing = $questions
            ->filter(fn ($question) => $question->is_required)
            ->reject(fn ($question) => $answersByQuestion->has($question->id))
            ->pluck('id')
            ->all();

        if ($missing !== []) {
            throw ValidationException::withMessages([
                'answers' => ['Не заполнены обязательные вопросы: '.implode(', ', $missing)],
            ]);
        }
    }

    private function storeQuestionAnswer(SurveyResponse $response, mixed $question, array $rawAnswer): void
    {
        $optionIds = array_values(array_unique($rawAnswer['option_ids'] ?? []));
        $textAnswer = isset($rawAnswer['text_answer']) ? trim((string) $rawAnswer['text_answer']) : null;

        match ($question->type) {
            'single_choice' => $this->storeSingleChoiceAnswer($response, $question, $optionIds, $textAnswer),
            'multiple_choice' => $this->storeMultipleChoiceAnswer($response, $question, $optionIds, $textAnswer),
            'text' => $this->storeTextAnswer($response, $question, $optionIds, $textAnswer),
            default => throw ValidationException::withMessages([
                'answers' => ["Неизвестный тип вопроса {$question->type}."],
            ]),
        };
    }

    private function storeSingleChoiceAnswer(SurveyResponse $response, mixed $question, array $optionIds, ?string $textAnswer): void
    {
        if ($textAnswer !== null && $textAnswer !== '') {
            throw ValidationException::withMessages([
                'answers' => ["Вопрос {$question->id} ожидает только один вариант ответа, а не текст."],
            ]);
        }

        if (count($optionIds) !== 1) {
            throw ValidationException::withMessages([
                'answers' => ["Для вопроса {$question->id} нужно выбрать ровно один вариант."],
            ]);
        }

        $optionId = $this->validateOptionBelongsToQuestion($question, $optionIds[0]);

        Answer::query()->create([
            'survey_response_id' => $response->id,
            'question_id' => $question->id,
            'question_option_id' => $optionId,
            'text_answer' => null,
        ]);
    }

    private function storeMultipleChoiceAnswer(SurveyResponse $response, mixed $question, array $optionIds, ?string $textAnswer): void
    {
        if ($textAnswer !== null && $textAnswer !== '') {
            throw ValidationException::withMessages([
                'answers' => ["Вопрос {$question->id} ожидает выбор вариантов, а не текст."],
            ]);
        }

        if ($optionIds === []) {
            throw ValidationException::withMessages([
                'answers' => ["Для вопроса {$question->id} нужно выбрать хотя бы один вариант."],
            ]);
        }

        foreach ($optionIds as $optionId) {
            $validatedOptionId = $this->validateOptionBelongsToQuestion($question, $optionId);

            Answer::query()->create([
                'survey_response_id' => $response->id,
                'question_id' => $question->id,
                'question_option_id' => $validatedOptionId,
                'text_answer' => null,
            ]);
        }
    }

    private function storeTextAnswer(SurveyResponse $response, mixed $question, array $optionIds, ?string $textAnswer): void
    {
        if ($optionIds !== []) {
            throw ValidationException::withMessages([
                'answers' => ["Для текстового вопроса {$question->id} нельзя передавать option_ids."],
            ]);
        }

        if ($textAnswer === null || $textAnswer === '') {
            throw ValidationException::withMessages([
                'answers' => ["Для вопроса {$question->id} требуется непустой текстовый ответ."],
            ]);
        }

        Answer::query()->create([
            'survey_response_id' => $response->id,
            'question_id' => $question->id,
            'question_option_id' => null,
            'text_answer' => $textAnswer,
        ]);
    }

    private function validateOptionBelongsToQuestion(mixed $question, int $optionId): int
    {
        if (! $question->options->contains('id', $optionId)) {
            throw ValidationException::withMessages([
                'answers' => ["Вариант {$optionId} не принадлежит вопросу {$question->id}."],
            ]);
        }

        return $optionId;
    }
}

<?php

namespace App\Services;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Survey;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class QuestionService
{
    public function __construct(private readonly SurveyService $surveyService)
    {
    }

    public function create(Survey $survey, array $data): Question
    {
        $this->surveyService->ensureDraft($survey);

        return $survey->questions()->create([
            'text' => $data['text'],
            'type' => $data['type'],
            'position' => $data['position'],
            'is_required' => $data['is_required'] ?? true,
        ]);
    }

    public function update(Question $question, array $data): Question
    {
        $this->surveyService->ensureDraft($question->survey);

        if ($data['type'] === 'text' && $question->options()->exists()) {
            throw new ConflictHttpException('Нельзя изменить тип вопроса на text, пока у него есть варианты ответа.');
        }

        $question->update([
            'text' => $data['text'],
            'type' => $data['type'],
            'position' => $data['position'],
            'is_required' => $data['is_required'] ?? true,
        ]);

        return $question->refresh()->load('options');
    }

    public function delete(Question $question): void
    {
        $this->surveyService->ensureDraft($question->survey);
        $question->delete();
    }

    public function createOption(Question $question, array $data): QuestionOption
    {
        $this->surveyService->ensureDraft($question->survey);

        if ($question->type === 'text') {
            throw new ConflictHttpException('Для вопроса типа text варианты ответа запрещены.');
        }

        return $question->options()->create([
            'label' => $data['label'],
            'position' => $data['position'],
        ]);
    }

    public function updateOption(QuestionOption $option, array $data): QuestionOption
    {
        $this->surveyService->ensureDraft($option->question->survey);

        if ($option->question->type === 'text') {
            throw new ConflictHttpException('Для вопроса типа text варианты ответа запрещены.');
        }

        $option->update([
            'label' => $data['label'],
            'position' => $data['position'],
        ]);

        return $option->refresh();
    }

    public function deleteOption(QuestionOption $option): void
    {
        $this->surveyService->ensureDraft($option->question->survey);
        $option->delete();
    }
}

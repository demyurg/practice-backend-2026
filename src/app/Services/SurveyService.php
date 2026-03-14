<?php

namespace App\Services;

use App\Models\Survey;
use App\Models\User;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class SurveyService
{
    public function create(User $author, array $data): Survey
    {
        return Survey::query()->create([
            'author_id' => $author->getKey(),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => 'draft',
        ]);
    }

    public function update(Survey $survey, array $data): Survey
    {
        $this->ensureDraft($survey);

        $survey->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
        ]);

        return $survey->refresh();
    }

    public function delete(Survey $survey): void
    {
        $this->ensureDraft($survey);

        $survey->delete();
    }

    public function ensureDraft(Survey $survey): void
    {
        if (! $survey->isDraft()) {
            throw new ConflictHttpException('Опрос можно изменять или удалять только в статусе draft.');
        }
    }

    public function publish(Survey $survey): Survey
    {
        $this->ensureDraft($survey);

        $survey->load('questions.options');

        if ($survey->questions->isEmpty()) {
            throw new ConflictHttpException('Нельзя опубликовать опрос без вопросов.');
        }

        foreach ($survey->questions as $question) {
            if (in_array($question->type, ['single_choice', 'multiple_choice'], true) && $question->options->isEmpty()) {
                throw new ConflictHttpException("Вопрос {$question->id} должен иметь хотя бы один вариант ответа.");
            }
        }

        $survey->update([
            'status' => 'published',
            'published_at' => now(),
            'closed_at' => null,
        ]);

        return $survey->refresh();
    }

    public function close(Survey $survey): Survey
    {
        if ($survey->status !== 'published') {
            throw new ConflictHttpException('Закрыть можно только опубликованный опрос.');
        }

        $survey->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        return $survey->refresh();
    }
}

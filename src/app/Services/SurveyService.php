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
}

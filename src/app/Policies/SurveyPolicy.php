<?php

namespace App\Policies;

use App\Models\Survey;
use App\Models\User;

class SurveyPolicy
{
    public function view(User $user, Survey $survey): bool
    {
        return $survey->author_id === $user->getKey()
            || in_array($survey->status, ['published', 'closed'], true);
    }

    public function update(User $user, Survey $survey): bool
    {
        return $survey->author_id === $user->getKey();
    }

    public function delete(User $user, Survey $survey): bool
    {
        return $survey->author_id === $user->getKey();
    }
}

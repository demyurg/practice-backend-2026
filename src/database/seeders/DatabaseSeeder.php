<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $author = User::factory()->create([
            'name' => 'Автор опросов',
            'email' => 'author@example.com',
        ]);

        $respondent = User::factory()->create([
            'name' => 'Респондент',
            'email' => 'respondent@example.com',
        ]);

        $draftSurvey = Survey::factory()->create([
            'author_id' => $author->id,
            'title' => 'Опрос для внутренней подготовки',
            'description' => 'Черновик опроса для редактирования структуры.',
        ]);

        Question::factory()->create([
            'survey_id' => $draftSurvey->id,
            'text' => 'Что нужно улучшить в анкете?',
            'type' => 'text',
            'position' => 1,
        ]);

        $publishedSurvey = Survey::factory()->published()->create([
            'author_id' => $author->id,
            'title' => 'Оценка качества сервиса',
            'description' => 'Публичный опрос после обращения в поддержку.',
        ]);

        $singleChoice = Question::factory()->create([
            'survey_id' => $publishedSurvey->id,
            'text' => 'Как вы оцениваете скорость ответа?',
            'type' => 'single_choice',
            'position' => 1,
        ]);

        QuestionOption::factory()->create([
            'question_id' => $singleChoice->id,
            'label' => 'Отлично',
            'position' => 1,
        ]);

        QuestionOption::factory()->create([
            'question_id' => $singleChoice->id,
            'label' => 'Хорошо',
            'position' => 2,
        ]);

        QuestionOption::factory()->create([
            'question_id' => $singleChoice->id,
            'label' => 'Нужно быстрее',
            'position' => 3,
        ]);

        $multipleChoice = Question::factory()->create([
            'survey_id' => $publishedSurvey->id,
            'text' => 'Какие каналы связи вам удобны?',
            'type' => 'multiple_choice',
            'position' => 2,
        ]);

        QuestionOption::factory()->create([
            'question_id' => $multipleChoice->id,
            'label' => 'Email',
            'position' => 1,
        ]);

        QuestionOption::factory()->create([
            'question_id' => $multipleChoice->id,
            'label' => 'Телефон',
            'position' => 2,
        ]);

        QuestionOption::factory()->create([
            'question_id' => $multipleChoice->id,
            'label' => 'Мессенджер',
            'position' => 3,
        ]);

        Question::factory()->create([
            'survey_id' => $publishedSurvey->id,
            'text' => 'Что нам стоит улучшить?',
            'type' => 'text',
            'position' => 3,
        ]);

        Survey::factory()->closed()->create([
            'author_id' => $respondent->id,
            'title' => 'Завершённый учебный опрос',
            'description' => 'Пример закрытого опроса для проверки фильтров.',
        ]);
    }
}

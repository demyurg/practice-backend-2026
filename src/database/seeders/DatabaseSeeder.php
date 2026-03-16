<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Survey;
use App\Models\Vote;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем пользователей
        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password123')
        ]);

        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => bcrypt('password123')
        ]);

        // Создаем опросы
        $survey1 = Survey::create([
            'title' => 'Любимый язык программирования',
            'description' => 'Какой язык программирования вы предпочитаете?',
            'options' => ['PHP', 'JavaScript', 'Python', 'Java', 'C#'],
            'created_by' => $user1->id,
            'expires_at' => now()->addDays(30)
        ]);

        $survey2 = Survey::create([
            'title' => 'Идеальное время для работы',
            'description' => 'В какое время вы наиболее продуктивны?',
            'options' => ['Утро', 'День', 'Вечер', 'Ночь'],
            'created_by' => $user2->id,
            'expires_at' => now()->addDays(15)
        ]);

        // Создаем голоса
        Vote::create([
            'survey_id' => $survey1->id,
            'user_id' => $user1->id,
            'option_index' => 0 // PHP
        ]);

        Vote::create([
            'survey_id' => $survey1->id,
            'user_id' => $user2->id,
            'option_index' => 1 // JavaScript
        ]);

        Vote::create([
            'survey_id' => $survey2->id,
            'user_id' => $user1->id,
            'option_index' => 2 // Вечер
        ]);
    }
}
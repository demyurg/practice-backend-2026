<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Survey;
use App\Models\Vote;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SurveyTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123')
        ]);

        $this->token = auth()->login($this->user);
    }

    /** @test */
    public function user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password123'
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'user', 'token']);
    }

    /** @test */
    public function user_can_login()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'token', 'user']);
    }

    /** @test */
    public function user_can_create_survey()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson('/api/surveys', [
            'title' => 'Test Survey',
            'description' => 'Test Description',
            'options' => ['Option 1', 'Option 2', 'Option 3']
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'survey']);
        
        $this->assertDatabaseHas('surveys', ['title' => 'Test Survey']);
    }

    /** @test */
    public function user_can_vote_in_survey()
    {
        $survey = Survey::create([
            'title' => 'Vote Test',
            'options' => ['Yes', 'No'],
            'created_by' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson("/api/surveys/{$survey->id}/vote", [
            'option_index' => 0
        ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Vote recorded successfully']);
        
        $this->assertDatabaseHas('votes', [
            'survey_id' => $survey->id,
            'user_id' => $this->user->id,
            'option_index' => 0
        ]);
    }

    /** @test */
    public function user_cannot_vote_twice_in_same_survey()
    {
        $survey = Survey::create([
            'title' => 'Double Vote Test',
            'options' => ['Yes', 'No'],
            'created_by' => $this->user->id
        ]);

        Vote::create([
            'survey_id' => $survey->id,
            'user_id' => $this->user->id,
            'option_index' => 0
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->postJson("/api/surveys/{$survey->id}/vote", [
            'option_index' => 1
        ]);

        $response->assertStatus(400)
            ->assertJson(['error' => 'You have already voted in this survey']);
    }

    /** @test */
    public function user_can_view_survey_results()
    {
        $survey = Survey::create([
            'title' => 'Results Test',
            'options' => ['Option A', 'Option B'],
            'created_by' => $this->user->id
        ]);

        Vote::create([
            'survey_id' => $survey->id,
            'user_id' => $this->user->id,
            'option_index' => 0
        ]);

        $response = $this->getJson("/api/surveys/{$survey->id}/results");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'survey_title',
                'results' => [
                    'total_votes',
                    'results' => [
                        '*' => ['option', 'votes', 'percentage']
                    ]
                ]
            ]);
    }
}

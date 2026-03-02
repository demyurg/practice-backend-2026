<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Resource;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected User $admin;
    protected Resource $resource;
    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();

        // Create users
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'role' => 'user',
        ]);

        $this->admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // Create resource
        $this->resource = Resource::create([
            'name' => 'Test Room',
            'capacity' => 10,
            'floor' => 1,
            'equipment' => ['Projector'],
            'is_active' => true,
        ]);

        // Get token
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);
        $this->token = $response->json('token');
    }

    public function test_user_can_create_booking(): void
    {
        $response = $this->postJson('/api/bookings', [
            'resource_id' => $this->resource->id,
            'start_time' => Carbon::now()->addDays(1)->setHour(10)->toDateTimeString(),
            'end_time' => Carbon::now()->addDays(1)->setHour(11)->toDateTimeString(),
        ], ['Authorization' => "Bearer {$this->token}"]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'booking']);
    }

    public function test_booking_overlap_is_rejected(): void
    {
        // Create first booking
        $startTime = Carbon::now()->addDays(1)->setHour(10);
        $endTime = $startTime->copy()->addHour();

        Booking::create([
            'user_id' => $this->user->id,
            'resource_id' => $this->resource->id,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => 'confirmed',
        ]);

        // Try to create overlapping booking
        $response = $this->postJson('/api/bookings', [
            'resource_id' => $this->resource->id,
            'start_time' => $startTime->copy()->addMinutes(30)->toDateTimeString(),
            'end_time' => $endTime->copy()->addHour()->toDateTimeString(),
        ], ['Authorization' => "Bearer {$this->token}"]);

        $response->assertStatus(409);
    }

    public function test_user_can_view_own_bookings(): void
    {
        Booking::create([
            'user_id' => $this->user->id,
            'resource_id' => $this->resource->id,
            'start_time' => Carbon::now()->addDays(1),
            'end_time' => Carbon::now()->addDays(1)->addHour(),
            'status' => 'confirmed',
        ]);

        $response = $this->getJson('/api/bookings', [
            'Authorization' => "Bearer {$this->token}",
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['bookings']);
    }

    public function test_user_cannot_access_without_token(): void
    {
        $response = $this->getJson('/api/bookings');

        $response->assertStatus(401);
    }

    public function test_user_can_cancel_own_booking(): void
    {
        $booking = Booking::create([
            'user_id' => $this->user->id,
            'resource_id' => $this->resource->id,
            'start_time' => Carbon::now()->addDays(1),
            'end_time' => Carbon::now()->addDays(1)->addHour(),
            'status' => 'confirmed',
        ]);

        $response = $this->deleteJson("/api/bookings/{$booking->id}", [], [
            'Authorization' => "Bearer {$this->token}",
        ]);

        $response->assertStatus(200);
        $this->assertEquals('cancelled', $booking->fresh()->status);
    }
}
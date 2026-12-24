<?php

namespace Tests\Feature\Api;

use App\Enums\BusinessStatus;
use App\Enums\UserStatus;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\WithPlexaData;
use Tests\TestCase;

class AuthAndAccessTest extends TestCase
{
    use RefreshDatabase, WithPlexaData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedPlexa();
    }

    public function test_student_registration_creates_profile_and_returns_token(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'New Student',
            'email' => 'new.student@plexa.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'student',
        ]);

        $response->assertCreated()->assertJsonStructure(['message', 'token', 'user' => ['id', 'role']]);
        $this->assertDatabaseHas('student_profiles', ['user_id' => $response->json('user.id')]);
    }

    public function test_business_registration_creates_pending_business_and_notification(): void
    {
        $category = Category::where('slug', 'food-and-cafes')->firstOrFail();

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'New Cafe',
            'email' => 'new.cafe@plexa.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'business',
            'business_name' => 'Molyko Student Cafe',
            'business_category_id' => $category->id,
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('businesses', [
            'owner_user_id' => $response->json('user.id'),
            'name' => 'Molyko Student Cafe',
            'verification_status' => BusinessStatus::Pending->value,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $response->json('user.id'),
            'type' => 'business_submitted',
        ]);
    }

    public function test_suspended_user_cannot_sign_in_or_use_existing_token(): void
    {
        $user = $this->makeStudent();
        $token = $user->createToken('mobile')->plainTextToken;

        $user->update(['status' => UserStatus::Suspended]);

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertStatus(403);

        $this->withToken($token)->getJson('/api/v1/auth/me')->assertStatus(403);
    }

    public function test_role_middleware_blocks_cross_role_access(): void
    {
        $student = $this->makeStudent();
        [$owner] = $this->makeBusiness();

        $this->actingAs($student, 'sanctum')->getJson('/api/v1/business/listings')->assertForbidden();
        $this->actingAs($student, 'sanctum')->getJson('/api/v1/saved')->assertOk();
        $this->actingAs($owner, 'sanctum')->getJson('/api/v1/saved')->assertForbidden();
        $this->actingAs($owner, 'sanctum')->getJson('/api/v1/business/listings')->assertOk();
    }

    public function test_logout_deletes_only_current_access_token(): void
    {
        $user = $this->makeStudent();
        $first = $user->createToken('mobile')->plainTextToken;
        $second = $user->createToken('mobile')->plainTextToken;

        $this->withToken($first)->postJson('/api/v1/auth/logout')->assertOk();
        $this->withToken($first)->getJson('/api/v1/auth/me')->assertUnauthorized();
        $this->withToken($second)->getJson('/api/v1/auth/me')->assertOk();
    }
}

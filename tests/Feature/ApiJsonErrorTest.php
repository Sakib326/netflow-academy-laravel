<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiJsonErrorTest extends TestCase
{
    use RefreshDatabase;

    private function user(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'API User',
            'email' => 'api@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'is_active' => true,
            'email_verified_at' => now(),
        ], $overrides));
    }

    public function test_login_returns_json_not_redirect_without_accept_header(): void
    {
        $this->user();

        $response = $this->post('/api/auth/login', [
            'email' => 'api@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422);
        $this->assertStringContainsString(
            'application/json',
            $response->headers->get('Content-Type') ?? ''
        );
    }

    public function test_login_unverified_returns_json_flag_without_accept_header(): void
    {
        $this->user(['email_verified_at' => null]);

        $response = $this->post('/api/auth/login', [
            'email' => 'api@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(422)->assertJsonPath('email_unverified', true);
    }

    public function test_login_validation_error_returns_json_without_accept_header(): void
    {
        $response = $this->post('/api/auth/login', ['email' => 'not-an-email']);

        $response->assertStatus(422)->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_login_success_returns_json_without_accept_header(): void
    {
        $this->user();

        $response = $this->post('/api/auth/login', [
            'email' => 'api@example.com',
            'password' => 'password123',
        ]);

        $response->assertOk()->assertJsonStructure(['message', 'user', 'token']);
    }
}

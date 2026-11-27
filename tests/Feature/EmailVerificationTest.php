<?php

namespace Tests\Feature;

use App\Mail\EmailVerificationCodeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    private function registerUser(array $overrides = [])
    {
        return $this->postJson('/api/auth/register', array_merge([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '+8801234567890',
        ], $overrides));
    }

    public function test_register_creates_unverified_user_and_sends_code(): void
    {
        $response = $this->registerUser();

        $response->assertStatus(201)
            ->assertJsonPath('email_verified', false)
            ->assertJsonMissingPath('token');

        $user = User::where('email', 'john@example.com')->first();

        $this->assertNotNull($user);
        $this->assertFalse($user->hasVerifiedEmail());
        $this->assertMatchesRegularExpression('/^\d{6}$/', $user->email_verification_code);
        $this->assertNotNull($user->email_verification_expires_at);
        $this->assertEquals('student', $user->role);

        Mail::assertSent(EmailVerificationCodeMail::class, function ($mail) use ($user) {
            return $mail->hasTo('john@example.com') && $mail->code === $user->email_verification_code;
        });
    }

    public function test_login_blocked_until_email_verified(): void
    {
        $this->registerUser();

        $response = $this->postJson('/api/auth/login', [
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('email_unverified', true)
            ->assertJsonValidationErrors('email');
    }

    public function test_verify_email_with_valid_code_returns_token(): void
    {
        $this->registerUser();
        $user = User::where('email', 'john@example.com')->first();

        $response = $this->postJson('/api/auth/verify-email', [
            'email' => 'john@example.com',
            'code' => $user->email_verification_code,
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Email verified successfully')
            ->assertJsonStructure(['user', 'token']);

        $user->refresh();
        $this->assertTrue($user->hasVerifiedEmail());
        $this->assertNull($user->email_verification_code);

        $this->postJson('/api/auth/login', [
            'email' => 'john@example.com',
            'password' => 'password123',
        ])->assertOk()->assertJsonStructure(['token']);
    }

    public function test_verify_email_rejects_wrong_code(): void
    {
        $this->registerUser();

        $this->postJson('/api/auth/verify-email', [
            'email' => 'john@example.com',
            'code' => '000000',
        ])->assertStatus(422)->assertJsonValidationErrors('code');
    }

    public function test_verify_email_rejects_expired_code(): void
    {
        $this->registerUser();
        $user = User::where('email', 'john@example.com')->first();
        $code = $user->email_verification_code;

        $user->forceFill(['email_verification_expires_at' => now()->subMinute()])->save();

        $this->postJson('/api/auth/verify-email', [
            'email' => 'john@example.com',
            'code' => $code,
        ])->assertStatus(422)->assertJsonValidationErrors('code');
    }

    public function test_verify_email_requires_six_digit_code(): void
    {
        $this->registerUser();

        $this->postJson('/api/auth/verify-email', [
            'email' => 'john@example.com',
            'code' => '12345',
        ])->assertStatus(422)->assertJsonValidationErrors('code');
    }

    public function test_resend_verification_issues_new_code_after_cooldown(): void
    {
        $this->registerUser();
        $user = User::where('email', 'john@example.com')->first();
        $firstCode = $user->email_verification_code;

        $user->forceFill(['email_verification_sent_at' => now()->subMinutes(2)])->save();

        $this->postJson('/api/auth/resend-verification', ['email' => 'john@example.com'])
            ->assertOk();

        $user->refresh();
        $this->assertMatchesRegularExpression('/^\d{6}$/', $user->email_verification_code);
        Mail::assertSent(EmailVerificationCodeMail::class, 2);
    }

    public function test_resend_verification_throttled_within_cooldown(): void
    {
        $this->registerUser();

        $this->postJson('/api/auth/resend-verification', ['email' => 'john@example.com'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_resend_verification_fails_when_already_verified(): void
    {
        $this->registerUser();
        $user = User::where('email', 'john@example.com')->first();
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->postJson('/api/auth/resend-verification', ['email' => 'john@example.com'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_registration_succeeds_even_when_mail_transport_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('Network is unreachable'));

        $response = $this->registerUser();

        $response->assertStatus(201)
            ->assertJsonPath('email_verified', false)
            ->assertJsonPath('verification_email_sent', false);

        $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
    }

    public function test_resend_reports_failure_and_does_not_start_cooldown(): void
    {
        $this->registerUser();
        $user = User::where('email', 'john@example.com')->first();
        $user->forceFill(['email_verification_sent_at' => now()->subMinutes(5)])->save();

        Mail::shouldReceive('to')->andThrow(new \RuntimeException('Network is unreachable'));

        $this->postJson('/api/auth/resend-verification', ['email' => 'john@example.com'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');

        $user->refresh();
        $this->assertTrue($user->canResendEmailVerification());
    }

    public function test_verification_code_is_not_exposed_in_responses(): void
    {
        $this->registerUser();
        $user = User::where('email', 'john@example.com')->first();

        $response = $this->postJson('/api/auth/verify-email', [
            'email' => 'john@example.com',
            'code' => $user->email_verification_code,
        ]);

        $payload = $response->json();
        $this->assertArrayNotHasKey('email_verification_code', $payload['user']);
        $this->assertArrayNotHasKey('email_verification_expires_at', $payload['user']);
    }
}

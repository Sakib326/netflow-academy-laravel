<?php

namespace Tests\Feature;

use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(): User
    {
        return User::create([
            'name' => 'Reset User',
            'email' => 'reset@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }

    public function test_forgot_password_sends_code_and_persists_it(): void
    {
        Mail::fake();
        $this->makeUser();

        $this->postJson('/api/auth/forgot-password', ['email' => 'reset@example.com'])
            ->assertOk();

        $user = User::where('email', 'reset@example.com')->first();
        $this->assertMatchesRegularExpression('/^\d{6}$/', $user->password_reset_code);
        $this->assertNotNull($user->password_reset_expires_at);

        Mail::assertSent(PasswordResetCodeMail::class, function ($mail) use ($user) {
            return $mail->hasTo('reset@example.com') && $mail->resetCode === $user->password_reset_code;
        });
    }

    public function test_forgot_password_returns_422_and_saves_no_code_when_mail_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('Network is unreachable'));
        $this->makeUser();

        $this->postJson('/api/auth/forgot-password', ['email' => 'reset@example.com'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');

        $user = User::where('email', 'reset@example.com')->first();
        $this->assertNull($user->password_reset_code);
        $this->assertNull($user->password_reset_expires_at);
    }

    public function test_reset_password_with_valid_code(): void
    {
        Mail::fake();
        $this->makeUser();

        $this->postJson('/api/auth/forgot-password', ['email' => 'reset@example.com'])->assertOk();
        $code = User::where('email', 'reset@example.com')->first()->password_reset_code;

        $this->postJson('/api/auth/reset-password', [
            'email' => 'reset@example.com',
            'code' => $code,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertOk();

        $user = User::where('email', 'reset@example.com')->first();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
        $this->assertNull($user->password_reset_code);
        $this->assertNull($user->password_reset_expires_at);
    }

    public function test_reset_password_with_expired_code_is_rejected(): void
    {
        $user = $this->makeUser();
        $user->forceFill([
            'password_reset_code' => '123456',
            'password_reset_expires_at' => now()->subMinute(),
        ])->save();

        $this->postJson('/api/auth/reset-password', [
            'email' => 'reset@example.com',
            'code' => '123456',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertStatus(422)->assertJsonValidationErrors('code');
    }

    public function test_reset_password_with_null_expiry_does_not_crash(): void
    {
        $user = $this->makeUser();
        $user->forceFill([
            'password_reset_code' => '123456',
            'password_reset_expires_at' => null,
        ])->save();

        $this->postJson('/api/auth/reset-password', [
            'email' => 'reset@example.com',
            'code' => '123456',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertStatus(422)->assertJsonValidationErrors('code');
    }

    public function test_reset_password_with_wrong_code_is_rejected(): void
    {
        $user = $this->makeUser();
        $user->forceFill([
            'password_reset_code' => '123456',
            'password_reset_expires_at' => now()->addMinutes(10),
        ])->save();

        $this->postJson('/api/auth/reset-password', [
            'email' => 'reset@example.com',
            'code' => '654321',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertStatus(422)->assertJsonValidationErrors('code');
    }
}

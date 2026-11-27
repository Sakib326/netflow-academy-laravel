<?php

/*
 * Dev helper: print the current verification code for an unverified user.
 *
 *   php artisan tinker --execute="require 'artisan-helpers/show-verification-code.php';"
 *
 * Or directly:
 *   php show-verification-code.php someone@example.com
 *
 * Do NOT ship this to production.
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$email = $argv[1] ?? null;

$query = App\Models\User::query();

if ($email) {
    $query->where('email', $email);
} else {
    $query->whereNull('email_verified_at')->latest('id')->limit(5);
}

$users = $query->get();

if ($users->isEmpty()) {
    echo "No matching unverified users.\n";
    exit(1);
}

foreach ($users as $user) {
    $expired = $user->email_verification_expires_at
        ? ($user->email_verification_expires_at->isPast() ? ' EXPIRED' : '')
        : '';

    printf(
        "%s | code=%s | expires=%s%s\n",
        $user->email,
        $user->email_verification_code ?? '(none)',
        $user->email_verification_expires_at?->toDateTimeString() ?? '(never sent)',
        $expired
    );
}

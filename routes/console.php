<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('shop:admin {email} {--name=Admin} {--password=}', function (string $email) {
    $password = $this->option('password') ?: $this->secret('Password (min 8 characters)');
    if (! $password || strlen($password) < 8) {
        $this->error('Password must be at least 8 characters.');

        return 1;
    }
    $user = User::firstOrNew(['email' => strtolower($email)]);
    $user->name = $user->exists ? $user->name : $this->option('name');
    $user->password = $password;
    $user->is_admin = true;
    $user->save();
    $this->info("Admin account ready: {$user->email}");

    return 0;
})->purpose('Create or promote an admin user');

Artisan::command('shop:admin-exists', function () {
    $exists = User::where('is_admin', true)->exists();
    $this->line($exists ? 'yes' : 'no');

    return $exists ? 0 : 1;
})->purpose('Exit code 0 when at least one admin account exists (used by deploy.sh)');

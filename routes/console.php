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

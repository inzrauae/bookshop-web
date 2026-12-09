<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::flush();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_register_login_logout(): void
    {
        $this->post('/register', [
            'name' => 'Nimal', 'email' => 'Nimal@Example.com', 'password' => 'secret123', 'password_confirmation' => 'secret123',
        ])->assertRedirect('/account');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'nimal@example.com', 'is_admin' => false]);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/login', ['email' => 'nimal@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'nimal@example.com', 'password' => 'secret123'])->assertRedirect('/account');
        $this->assertAuthenticated();
    }

    public function test_register_cannot_make_admin(): void
    {
        $this->post('/register', [
            'name' => 'Hacker', 'email' => 'h@example.com', 'password' => 'secret123', 'password_confirmation' => 'secret123', 'is_admin' => 1,
        ]);
        $this->assertFalse(User::where('email', 'h@example.com')->first()->is_admin);
    }

    public function test_duplicate_email_rejected(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);
        $this->post('/register', [
            'name' => 'X', 'email' => 'taken@example.com', 'password' => 'secret123', 'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('email');
    }

    public function test_login_is_rate_limited(): void
    {
        User::factory()->create(['email' => 'u@example.com']);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'u@example.com', 'password' => 'nope']);
        }
        $this->post('/login', ['email' => 'u@example.com', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_login_redirects_to_dashboard(): void
    {
        $admin = User::factory()->create(['email' => 'a@example.com']);
        $admin->is_admin = true;
        $admin->save();
        $this->post('/login', ['email' => 'a@example.com', 'password' => 'password'])->assertRedirect('/admin');
    }

    public function test_guests_are_redirected_from_account(): void
    {
        $this->get('/account')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_password_reset_flow(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'r@example.com']);

        $this->post('/forgot-password', ['email' => 'r@example.com'])->assertSessionHas('success');
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('success');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use (&$token) {
            $token = $n->token;

            return true;
        });

        $this->get('/reset-password/' . $token . '?email=r@example.com')->assertOk();
        $this->post('/reset-password', [
            'token' => $token, 'email' => 'r@example.com', 'password' => 'newpass123', 'password_confirmation' => 'newpass123',
        ])->assertRedirect('/login');
        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
    }

    public function test_profile_and_password_update(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/account/profile')->assertOk();
        $this->actingAs($user)->put('/account/profile', [
            'name' => 'New Name', 'email' => $user->email, 'phone' => '0771234567', 'district' => 'Kandy',
        ])->assertSessionHas('success');
        $this->assertSame('New Name', $user->fresh()->name);

        $this->actingAs($user)->put('/account/password', [
            'current_password' => 'wrong', 'password' => 'brandnew1', 'password_confirmation' => 'brandnew1',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($user)->put('/account/password', [
            'current_password' => 'password', 'password' => 'brandnew1', 'password_confirmation' => 'brandnew1',
        ])->assertSessionHas('success');
        $this->assertTrue(Hash::check('brandnew1', $user->fresh()->password));
    }
}

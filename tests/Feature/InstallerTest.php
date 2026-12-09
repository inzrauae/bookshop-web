<?php

namespace Tests\Feature;

use App\Http\Controllers\InstallController;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstallerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::flush();
        @unlink(InstallController::lockFile());
        config(['app.install_key' => 'test-key-123']);
    }

    protected function tearDown(): void
    {
        @unlink(InstallController::lockFile());
        parent::tearDown();
    }

    public function test_fresh_upload_without_tables_redirects_to_installer(): void
    {
        \Illuminate\Support\Facades\Schema::drop('books');
        \Illuminate\Support\Facades\Schema::drop('migrations');

        $this->get('/')->assertRedirect('/install');
        $this->get('/install')->assertOk();
    }

    public function test_installer_requires_correct_key_then_locks(): void
    {
        $this->get('/install')->assertOk();

        $payload = ['name' => 'Owner', 'email' => 'owner@example.com', 'password' => 'secret123', 'password_confirmation' => 'secret123', 'demo' => '1'];

        $this->post('/install', $payload + ['install_key' => 'wrong'])->assertSessionHas('error');
        $this->assertFileDoesNotExist(InstallController::lockFile());

        $this->post('/install', $payload + ['install_key' => 'test-key-123'])->assertRedirect('/login');
        $this->assertFileExists(InstallController::lockFile());
        $this->assertTrue(User::where('email', 'owner@example.com')->first()->is_admin);
        $this->assertDatabaseHas('books', ['slug' => 'the-alchemist']);

        $this->get('/install')->assertNotFound();
        $this->post('/install', $payload + ['install_key' => 'test-key-123'])->assertNotFound();
    }

    public function test_installer_disabled_without_key(): void
    {
        config(['app.install_key' => '']);
        $this->post('/install', ['install_key' => 'x', 'name' => 'a', 'email' => 'a@b.co', 'password' => 'secret123', 'password_confirmation' => 'secret123'])
            ->assertSessionHas('error');
        $this->assertFileDoesNotExist(InstallController::lockFile());
    }
}

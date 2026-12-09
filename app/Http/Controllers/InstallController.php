<?php

namespace App\Http\Controllers;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Throwable;

/**
 * One-time web installer for cPanel hosting without SSH.
 * Protected by INSTALL_KEY in .env and disabled forever once storage/app/installed.lock exists.
 */
class InstallController extends Controller
{
    public static function lockFile(): string
    {
        return storage_path('app/installed.lock');
    }

    public function show()
    {
        abort_if(file_exists(self::lockFile()), 404);

        return view('install', ['checks' => $this->checks()]);
    }

    public function run(Request $request)
    {
        abort_if(file_exists(self::lockFile()), 404);

        $key = (string) config('app.install_key');
        if ($key === '') {
            return back()->with('error', 'Set INSTALL_KEY in your .env file first.');
        }

        $data = $request->validate([
            'install_key' => ['required', 'string'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'demo' => ['nullable', 'boolean'],
        ]);

        if (! hash_equals($key, $data['install_key'])) {
            return back()->withInput($request->except('password', 'password_confirmation', 'install_key'))
                ->with('error', 'The install key is not correct.');
        }

        try {
            DB::connection()->getPdo();
        } catch (Throwable $e) {
            return back()->withInput($request->except('password', 'password_confirmation', 'install_key'))
                ->with('error', 'Cannot connect to the database. Check DB_* values in .env. (' . $e->getMessage() . ')');
        }

        try {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);
            if ($request->boolean('demo')) {
                Artisan::call('db:seed', ['--class' => DemoSeeder::class, '--force' => true]);
            }

            $admin = User::firstOrNew(['email' => strtolower($data['email'])]);
            $admin->name = $data['name'];
            $admin->password = $data['password'];
            $admin->is_admin = true;
            $admin->save();

            file_put_contents(self::lockFile(), 'Installed at ' . now()->toDateTimeString());
            Artisan::call('optimize:clear');
        } catch (Throwable $e) {
            return back()->withInput($request->except('password', 'password_confirmation', 'install_key'))
                ->with('error', 'Installation failed: ' . $e->getMessage());
        }

        return redirect()->route('login')->with('success', 'Installation complete! Log in with your admin account.');
    }

    private function checks(): array
    {
        $db = true;
        try {
            DB::connection()->getPdo();
        } catch (Throwable) {
            $db = false;
        }

        return [
            'PHP 8.2 or newer' => version_compare(PHP_VERSION, '8.2.0', '>='),
            'PDO MySQL extension' => extension_loaded('pdo_mysql'),
            'Mbstring extension' => extension_loaded('mbstring'),
            'OpenSSL extension' => extension_loaded('openssl'),
            'Fileinfo extension (image uploads)' => extension_loaded('fileinfo'),
            'storage/ is writable' => is_writable(storage_path()),
            'bootstrap/cache/ is writable' => is_writable(base_path('bootstrap/cache')),
            'public/uploads/ is writable' => is_writable(public_path('uploads')),
            'APP_KEY is set' => (string) config('app.key') !== '',
            'INSTALL_KEY is set' => (string) config('app.install_key') !== '',
            'Database connection works' => $db,
        ];
    }
}

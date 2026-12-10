<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EnsureAdminCommand extends Command
{
    protected $signature = 'admin:ensure
        {email : Admin email address}
        {--name=Admin : Display name}
        {--password= : Password (random if omitted)}';

    protected $description = 'Create an admin user if missing, or reset the password of an existing one';

    public function handle(): int
    {
        $email = $this->argument('email');
        $password = $this->option('password') ?: Str::password(12);

        $user = DB::transaction(function () use ($email, $password) {
            $user = User::where('email', $email)->first();

            if ($user) {
                $user->update([
                    'role' => 'admin',
                    'is_active' => true,
                    'password' => $password,
                ]);
            } else {
                $user = User::create([
                    'name' => $this->option('name'),
                    'email' => $email,
                    'password' => $password,
                    'role' => 'admin',
                    'is_active' => true,
                ]);
            }

            if (!$user->admin) {
                Admin::create([
                    'user_id' => $user->id,
                    'admin_code' => 'ADM-' . str_pad((string) $user->id, 3, '0', STR_PAD_LEFT),
                    'access_level' => 'super',
                ]);
            }

            return $user;
        });

        $this->info("Admin ready: {$user->email}");
        $this->info("Password: {$password}");

        return self::SUCCESS;
    }
}

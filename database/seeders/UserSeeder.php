<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Seed the admin and demo employees. Passwords come from env, or are
     * generated randomly and printed once (never hard-coded).
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'admin', 'email' => env('ADMIN_EMAIL', 'admin@example.com'), 'role' => User::ROLE_ADMIN, 'password' => env('ADMIN_PASSWORD')],
        ];

        if (app()->isLocal()) {
            foreach (range(1, 4) as $i) {
                $accounts[] = ['name' => "employee {$i}", 'email' => "employee{$i}@example.com", 'role' => User::ROLE_EMPLOYEE, 'password' => null];
            }
        }

        foreach ($accounts as $account) {
            $password = $account['password'] ?: Str::password(20);

            $user = new User([
                'name' => $account['name'],
                'email' => $account['email'],
                'password' => $password,
            ]);
            $user->role = $account['role'];
            $user->email_verified_at = now();
            $user->save();

            if (! $account['password']) {
                $this->command?->warn("{$user->email} ({$user->role}) password: {$password}");
            }
        }
    }
}

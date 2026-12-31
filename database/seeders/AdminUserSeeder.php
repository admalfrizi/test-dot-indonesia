<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed primary role accounts with distinct, realistic passwords for testing and documentation.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@dot.co.id'],
            [
                'name' => 'Super Administrator',
                'password' => 'SAdm-APwo8G!',
                'role' => UserRole::SuperAdmin,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'projectadmin@dot.co.id'],
            [
                'name' => 'Raka Pratama',
                'password' => 'PAdm-4EZPLw!',
                'role' => UserRole::ProjectAdmin,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'staff@dot.co.id'],
            [
                'name' => 'Nadia Putri',
                'password' => 'Stf1-Fp7eNk!',
                'role' => UserRole::Staff,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'staff2@dot.co.id'],
            [
                'name' => 'Dimas Saputra',
                'password' => 'Stf2-heLTtE!',
                'role' => UserRole::Staff,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}

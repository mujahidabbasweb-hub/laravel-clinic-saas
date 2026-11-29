<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('SUPER_ADMIN_EMAIL');
        $password = env('SUPER_ADMIN_PASSWORD');

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || ! is_string($password) || strlen($password) < 16) {
            throw new RuntimeException('Set SUPER_ADMIN_EMAIL and a SUPER_ADMIN_PASSWORD of at least 16 characters before seeding.');
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->name = 'Super Admin';
        $admin->password = Hash::make($password);
        $admin->role = User::ROLE_ADMIN;
        $admin->is_active = true;
        $admin->save();
    }
}

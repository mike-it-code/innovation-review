<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@innovationreview.co.ke');
        $password = env('ADMIN_PASSWORD');
        if (! $password) {
            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => 'Innovation Review Editorial', 'password' => Hash::make($password), 'role' => 'super_admin']
        );
    }
}

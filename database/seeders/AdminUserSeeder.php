<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::where('name', 'super_admin')->first();

        User::updateOrCreate(
            ['email' => 'admin@school.test'],
            [
                'role_id' => $superAdminRole?->id,
                'name' => 'System Administrator',
                'password' => Hash::make('ChangeMe123!'),
                'status' => 'active',
                'theme_preference' => 'light',
            ]
        );
    }
}
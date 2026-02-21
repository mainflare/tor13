<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Seed roles
        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'Super Admin', 'guard_name' => 'web'],
            ['id' => 2, 'name' => 'Admin', 'guard_name' => 'web'],
            ['id' => 3, 'name' => 'Moderator', 'guard_name' => 'web'],
        ]);

        // Seed users
        User::factory()->create([
            'name' => 'Super Admin User',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('superadminpassword'),
            'role_id' => 1,
        ]);

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('adminpassword'),
            'role_id' => 2,
        ]);

        User::factory()->create([
            'name' => 'Moderator User',
            'email' => 'moderator@example.com',
            'password' => Hash::make('moderatorpassword'),
            'role_id' => 3,
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'AdminN8N@gmail.com'],
            [
                'name' => 'Admin N8N',
                'password' => Hash::make('PWAdminN8N90-='),
                'role' => 'admin',
                'phone' => null,
            ]
        );

        // Create regular user
        User::updateOrCreate(
            ['email' => 'ptsejahtera3@gmail.com'],
            [
                'name' => 'PT Sejahtera 3',
                'password' => Hash::make('dummy122300'),
                'role' => 'user',
                'phone' => null,
            ]
        );
    }
}

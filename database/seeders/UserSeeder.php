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
        User::create([
            'name' => 'Admin N8N',
            'email' => 'AdminN8N@gmail.com',
            'password' => Hash::make('PWAdminN8N90-='),
            'role' => 'admin',
            'phone' => null,
        ]);

        // Create regular user
        User::create([
            'name' => 'PT Sejahtera 3',
            'email' => 'ptsejahtera3@gmail.com',
            'password' => Hash::make('dummy122300'),
            'role' => 'user',
            'phone' => null,
        ]);
    }
}

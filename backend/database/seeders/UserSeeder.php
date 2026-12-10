<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Jóska',
            'email' => 'admin@example.com',
            'password' => 'adminpw',
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'User Jenő',
            'email' => 'jeno@example.com',
            'password' => 'userpw'
        ]);
    }
}

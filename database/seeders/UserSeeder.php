<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'login' => 'test1',
                'email' => 'test1@gmail.com',
                'phone' => '79998887766',
                'password' => 'password123',
                'role_id' => 1,
            ],
            [
                'login' => 'test2',
                'email' => 'test2@gmail.com',
                'phone' => '79998887767',
                'password' => 'password123',
                'role_id' => 1,
            ],
            [
                'login' => 'admin',
                'email' => 'admin@gmail.com',
                'phone' => '79998887768',
                'password' => 'password123',
                'role_id' => 2,
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {

        // Admin
        User::create([
            'name' => "مدير النظام",
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'admin' => true,
            'Courses_count' => 100,
            'members_count' => 1000
        ]);

        // Users
        User::create([
            'name' => "أحمد محمد",
            'email' => 'ahmad@gmail.com',
            'password' => Hash::make('123456'),
            'Courses_count' => 10,
            'members_count' => 100
        ]);

        User::create([
            'name' => "سارة علي",
            'email' => 'sara@gmail.com',
            'password' => Hash::make('123456'),
            'Courses_count' => 10,
            'members_count' => 100
        ]);

        User::create([
            'name' => "رامي يوسف",
            'email' => 'rami@gmail.com',
            'password' => Hash::make('123456'),
            'Courses_count' => 10,
            'members_count' => 100
        ]);

        User::create([
            'name' => "لينا خالد",
            'email' => 'lina@gmail.com',
            'password' => Hash::make('123456'),
            'Courses_count' => 10,
            'members_count' => 100
        ]);
    }
}
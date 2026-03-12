<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@victorycollege.ac.zw'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'approved',
            ]
        );

        // Teachers
        $teachers = [
            ['name' => 'Takudzwa Mashava', 'email' => 't.mashava@victorycollege.ac.zw'],
            ['name' => 'Elena Moyo', 'email' => 'e.moyo@victorycollege.ac.zw'],
            ['name' => 'Samuel Phiri', 'email' => 's.phiri@victorycollege.ac.zw'],
        ];

        foreach ($teachers as $teacher) {
            User::updateOrCreate(
                ['email' => $teacher['email']],
                [
                    'name' => $teacher['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'teacher',
                    'status' => 'approved',
                ]
            );
        }

        // Students
        $students = [
            ['name' => 'Farai Gumbo', 'email' => 'f.gumbo@student.victorycollege.ac.zw'],
            ['name' => 'Tapiwa Nyoni', 'email' => 't.nyoni@student.victorycollege.ac.zw'],
            ['name' => 'Rumbidzai Sibanda', 'email' => 'r.sibanda@student.victorycollege.ac.zw'],
        ];

        foreach ($students as $student) {
            User::updateOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'student',
                    'status' => 'approved',
                ]
            );
        }
    }
}

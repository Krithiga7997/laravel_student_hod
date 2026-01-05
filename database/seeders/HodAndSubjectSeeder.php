<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Subject;

class HodAndSubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create HOD
        User::create([
            'name' => 'HOD',
            'email' => 'hod@college.edu',
            'password' => Hash::make('hod123'),
            'role' => 'hod'
        ]);

        // Create Student
        User::create([
            'name' => 'Student',
            'email' => 'student@college.edu',
            'password' => Hash::make('student123'),
            'role' => 'student'
        ]);

        // Sample subjects
        Subject::insert([
            ['name' => 'Programming in C', 'code' => 'CS101', 'department' => 'CSE', 'semester' => 1],
            ['name' => 'Data Structures', 'code' => 'CS201', 'department' => 'CSE', 'semester' => 2],
            ['name' => 'Digital Electronics', 'code' => 'EC101', 'department' => 'ECE', 'semester' => 1],
        ]);

    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// app/Http/Controllers/StudentController.php
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function showRegistrationForm()
    {
        return view('student.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'register_number' => 'required|unique:students',
            'department' => 'required|string',
            'semester' => 'required|integer|min:1|max:8',
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('temporary'), // or let them set later
            'role' => 'student'
        ]);

        // Create student record
        Student::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'register_number' => $request->register_number,
            'email' => $request->email,
            'department' => $request->department,
            'semester' => $request->semester,
            'status' => 'Pending'
        ]);

        return back()->with('message', 'Registration submitted. Await HOD verification.');
    }
}
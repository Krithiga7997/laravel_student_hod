<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Subject;


class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = auth::user()->student;

        if (!$student || $student->status !== 'Verified') {
            return view('student.pending');
        }

        // Fetch subjects for student's dept & semester
        $subjects = Subject::where('department', $student->department)
                          ->where('semester', $student->semester)
                          ->get();

        return view('student.dashboard', compact('subjects'));
    }
}
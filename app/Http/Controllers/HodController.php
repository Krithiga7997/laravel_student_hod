<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class HodController extends Controller
{
    public function dashboard()
    {
        $hodDepartment = auth::user()->name; // Or store dept in users table
        // 👉 Better: Add 'department' column to users for HOD
        // For now, assume HOD email reveals dept: cse.hod@...

        $dept = 'CSE'; // Hardcoded for demo — improve later
        //$dept = auth::user()->department;

        $pendingStudents = Student::where('department', $dept)
                                  ->where('status', 'Pending')
                                  ->with('user')
                                  ->get();

        return view('hod.dashboard', compact('pendingStudents'));
    }

    public function approve(Student $student)
    {
        $student->update(['status' => 'Verified']);
        return back()->with('success', 'Student approved.');
    }
}
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HodController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//Student Register & Request
Route::get('/student/register', [StudentController::class, 'showRegistrationForm'])->name('student.register');
Route::post('/student/register', [StudentController::class, 'register']);

//
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//HOD Dashboard & Approve Student request
Route::middleware(['auth', 'is_hod'])->prefix('hod')->group(function () {
    Route::get('/dashboard', [HodController::class, 'dashboard'])->name('hod.dashboard');
    Route::post('/approve/{student}', [HodController::class, 'approve'])->name('hod.approve');
});

//Student Dashboard
Route::middleware(['auth', 'role:student'])->get('/student/dashboard', [StudentController::class, 'index'])->name('student.dashboard');

require __DIR__.'/auth.php';

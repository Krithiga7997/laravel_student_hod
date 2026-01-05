@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Student Registration</h2>
    @if(session('message'))
        <div class="alert alert-info">{{ session('message') }}</div>
    @endif
    <form method="POST" action="{{ route('student.register') }}">
        @csrf
        <input type="text" name="name" placeholder="Student Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="text" name="register_number" placeholder="Register Number" required><br><br>
        <input type="text" name="department" placeholder="Department (e.g., CSE)" required><br><br>
        <select name="semester" required>
            <option value="">Select Semester</option>
            @for($i = 1; $i <= 8; $i++)
                <option value="{{ $i }}">{{ $i }}</option>
            @endfor
        </select><br><br>
        <button type="submit">Register</button>
    </form>
</div>
@endsection
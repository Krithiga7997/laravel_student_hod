@extends('layouts.app')
@section('content')
<h2>HOD Dashboard - Pending Verifications</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($pendingStudents->isEmpty())
    <p>No pending students.</p>
@else
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Name</th>
                <th>Register No</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendingStudents as $student)
            <tr>
                <td>{{ $student->user->name }}</td>
                <td>{{ $student->register_number }}</td>
                <td>
                    <form method="POST" action="{{ route('hod.approve', $student) }}">
                        @csrf
                        @method('POST')
                        <button type="submit">Approve</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
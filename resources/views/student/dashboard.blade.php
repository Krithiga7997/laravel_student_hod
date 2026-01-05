@extends('layouts.app')
@section('content')
<h2>Student Dashboard</h2>
<h3>Subjects (Semester {{ auth()->user()->student->semester }})</h3>
@if($subjects->isEmpty())
    <p>No subjects assigned.</p>
@else
    <ul>
        @foreach($subjects as $subject)
            <li>{{ $subject->code }} - {{ $subject->name }}</li>
        @endforeach
    </ul>
@endif
@endsection
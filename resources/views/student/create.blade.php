@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <h1>Create Student</h1>
    @include('partials.errors')
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        @include('student.form', ['student' => null])
        <button type="submit">Create Student</button>
    </form>
    <a href="{{ route('students.index') }}">Back to Students</a>
@endsection

@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <h1>Edit Student</h1>
    @include('partials.errors')
    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        @include('student.form')
        <button type="submit">Update Student</button>
    </form>
    <a href="{{ route('students.index') }}">Back to Students</a>
@endsection

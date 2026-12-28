@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <h1>{{ $course->name }}</h1>
    <p><strong>Description:</strong> {{ $course->description }}</p>
    <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
    <p><strong>Fee:</strong> {{ number_format((float) $course->fee, 2) }}</p>
    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
    <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>
    <a href="{{ route('courses.edit', $course) }}">Edit Course</a>
    <br>
    <a href="{{ route('courses.index') }}">Back to Courses</a>
@endsection

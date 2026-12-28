@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h1>Create Course</h1>
    @include('partials.errors')
    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        @include('course.form', ['course' => null])
        <button type="submit">Create Course</button>
    </form>
    <a href="{{ route('courses.index') }}">Back to Courses</a>
@endsection

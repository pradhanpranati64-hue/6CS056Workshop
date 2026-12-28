<!DOCTYPE html>
<html><head><title>Course Details</title></head><body>
<h1>{{ $course->name }}</h1>
<p><strong>Description:</strong> {{ $course->description }}</p>
<p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
<p><strong>Fee:</strong> {{ number_format($course->fee, 2) }}</p>
<p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
<p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>
<a href="{{ route('courses.edit', $course->id) }}">Edit Course</a>
<a href="{{ route('courses.index') }}">Back</a></body></html>

<!DOCTYPE html>
<html><head><title>Courses</title></head><body>
<h1>Courses</h1>
@if(session('success'))<p>{{ session('success') }}</p>@endif
<a href="{{ route('courses.create') }}">Create Course</a>
<table border="1" cellpadding="10"><tr><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Active</th><th>Actions</th></tr>
@forelse($courses as $course)
<tr><td>{{ $course->name }}</td><td>{{ $course->duration }} weeks</td><td>{{ number_format($course->fee, 2) }}</td><td>{{ $course->difficulty }}</td><td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
<td><a href="{{ route('courses.show', $course->id) }}">View</a><a href="{{ route('courses.edit', $course->id) }}">Edit</a>
<form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button>Delete</button></form></td></tr>
@empty<tr><td colspan="6">No courses found.</td></tr>@endforelse
</table></body></html>

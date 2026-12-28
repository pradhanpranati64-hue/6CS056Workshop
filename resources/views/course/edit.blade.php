<!DOCTYPE html>
<html><head><title>Edit Course</title></head><body>
<h1>Edit Course</h1>
@if($errors->any())<div><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form action="{{ route('courses.update', $course->id) }}" method="POST">@csrf @method('PUT')
<p>Name: <input name="name" value="{{ old('name', $course->name) }}"></p>
<p>Description: <textarea name="description">{{ old('description', $course->description) }}</textarea></p>
<p>Duration: <input type="number" name="duration" value="{{ old('duration', $course->duration) }}"></p>
<p>Fee: <input type="number" step="0.01" name="fee" value="{{ old('fee', $course->fee) }}"></p>
<p>Difficulty: <select name="difficulty">@foreach(['Easy','Medium','Hard'] as $level)<option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>@endforeach</select></p>
<input type="hidden" name="is_active" value="0"><p>Active: <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active))></p>
<button>Update Course</button></form>
<a href="{{ route('courses.index') }}">Back</a></body></html>

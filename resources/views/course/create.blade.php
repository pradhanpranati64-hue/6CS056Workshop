<!DOCTYPE html>
<html><head><title>Create Course</title></head><body>
<h1>Create Course</h1>
@if($errors->any())<div><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form action="{{ route('courses.store') }}" method="POST">@csrf
<p>Name: <input name="name" value="{{ old('name') }}"></p>
<p>Description: <textarea name="description">{{ old('description') }}</textarea></p>
<p>Duration: <input type="number" name="duration" value="{{ old('duration') }}"></p>
<p>Fee: <input type="number" step="0.01" name="fee" value="{{ old('fee') }}"></p>
<p>Difficulty: <select name="difficulty">@foreach(['Easy','Medium','Hard'] as $level)<option value="{{ $level }}" @selected(old('difficulty') === $level)>{{ $level }}</option>@endforeach</select></p>
<input type="hidden" name="is_active" value="0"><p>Active: <input type="checkbox" name="is_active" value="1" @checked(old('is_active', 1))></p>
<button>Create Course</button></form>
<a href="{{ route('courses.index') }}">Back</a></body></html>

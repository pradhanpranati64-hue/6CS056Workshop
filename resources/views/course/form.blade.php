@if($errors->any())
    <ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
@endif
<p>Name <input name="name" value="{{ old('name', $course?->name) }}"></p>
<p>Description <textarea name="description">{{ old('description', $course?->description) }}</textarea></p>
<p>Duration (weeks) <input type="number" name="duration" value="{{ old('duration', $course?->duration) }}"></p>
<p>Fee <input type="number" step="0.01" name="fee" value="{{ old('fee', $course?->fee) }}"></p>
<p>Difficulty <select name="difficulty">
    @foreach(['Easy', 'Medium', 'Hard'] as $level)
        <option @selected(old('difficulty', $course?->difficulty) === $level)>{{ $level }}</option>
    @endforeach
</select></p>
<p>Active <select name="is_active">
    <option value="1" @selected(old('is_active', $course?->is_active ?? 1) == 1)>Yes</option>
    <option value="0" @selected(old('is_active', $course?->is_active ?? 1) == 0)>No</option>
</select></p>

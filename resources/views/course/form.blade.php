<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
        <input id="name" name="name" value="{{ old('name', $course?->name) }}" @class([
            'mt-1 block w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('name'),
            'border-slate-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('name'),
        ]) @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @error('name') <p id="name-error" class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
        <textarea id="description" name="description" rows="4" @class([
            'mt-1 block w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('description'),
            'border-slate-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('description'),
        ]) @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $course?->description) }}</textarea>
        @error('description') <p id="description-error" class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="duration" class="block text-sm font-medium text-slate-700">Duration (weeks)</label>
        <input id="duration" type="number" name="duration" value="{{ old('duration', $course?->duration) }}" @class([
            'mt-1 block w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('duration'),
            'border-slate-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('duration'),
        ]) @error('duration') aria-invalid="true" aria-describedby="duration-error" @enderror>
        @error('duration') <p id="duration-error" class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="fee" class="block text-sm font-medium text-slate-700">Fee</label>
        <input id="fee" type="number" step="0.01" name="fee" value="{{ old('fee', $course?->fee) }}" @class([
            'mt-1 block w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('fee'),
            'border-slate-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('fee'),
        ]) @error('fee') aria-invalid="true" aria-describedby="fee-error" @enderror>
        @error('fee') <p id="fee-error" class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="difficulty" class="block text-sm font-medium text-slate-700">Difficulty</label>
        <select id="difficulty" name="difficulty" @class([
            'mt-1 block w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('difficulty'),
            'border-slate-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('difficulty'),
        ]) @error('difficulty') aria-invalid="true" aria-describedby="difficulty-error" @enderror>
            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option @selected(old('difficulty', $course?->difficulty) === $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('difficulty') <p id="difficulty-error" class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="is_active" class="block text-sm font-medium text-slate-700">Active</label>
        <select id="is_active" name="is_active" @class([
            'mt-1 block w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('is_active'),
            'border-slate-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('is_active'),
        ]) @error('is_active') aria-invalid="true" aria-describedby="is_active-error" @enderror>
            <option value="1" @selected(old('is_active', $course?->is_active ?? 1) == 1)>Yes</option>
            <option value="0" @selected(old('is_active', $course?->is_active ?? 1) == 0)>No</option>
        </select>
        @error('is_active') <p id="is_active-error" class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $student?->name) }}" @class([
            'mt-1 block w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('name'),
            'border-slate-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('name'),
        ]) @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @error('name') <p id="name-error" class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $student?->email) }}" @class([
            'mt-1 block w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('email'),
            'border-slate-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('email'),
        ]) @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        @error('email') <p id="email-error" class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="phone" class="block text-sm font-medium text-slate-700">Phone</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $student?->phone) }}" @class([
            'mt-1 block w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('phone'),
            'border-slate-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('phone'),
        ]) @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
        @error('phone') <p id="phone-error" class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="address" class="block text-sm font-medium text-slate-700">Address</label>
        <textarea id="address" name="address" rows="4" @class([
            'mt-1 block w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('address'),
            'border-slate-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('address'),
        ]) @error('address') aria-invalid="true" aria-describedby="address-error" @enderror>{{ old('address', $student?->address) }}</textarea>
        @error('address') <p id="address-error" class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="date_of_birth" class="block text-sm font-medium text-slate-700">Date of Birth</label>
        <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $student?->date_of_birth?->format('Y-m-d')) }}" @class([
            'mt-1 block w-full rounded-md border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('date_of_birth'),
            'border-slate-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('date_of_birth'),
        ]) @error('date_of_birth') aria-invalid="true" aria-describedby="date_of_birth-error" @enderror>
        @error('date_of_birth') <p id="date_of_birth-error" class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

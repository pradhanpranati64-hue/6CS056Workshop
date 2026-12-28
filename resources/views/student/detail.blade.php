@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-700">Student record</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Student Details</h1>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('students.edit', $student) }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Edit Student
                </a>
                <a href="{{ route('students.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                    Back to Students
                </a>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 md:grid-cols-2">
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">ID</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->id }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Name</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->name }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Email</dt>
                <dd class="mt-1 break-words text-base font-semibold text-slate-900">{{ $student->email }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Phone</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->phone }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 md:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Address</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-900">{{ $student->address }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Date of Birth</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Age</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
        </dl>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-700">Course details</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">{{ $course->name }}</h1>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('courses.edit', $course) }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Edit Course
                </a>
                <a href="{{ route('courses.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                    Back to Courses
                </a>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 md:grid-cols-2">
            <div class="rounded-lg bg-slate-50 p-4 md:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Description</dt>
                <dd class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-900">{{ $course->description }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Duration</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $course->duration }} weeks</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Fee</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ number_format((float) $course->fee, 2) }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Difficulty</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $course->difficulty }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Active</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
        </dl>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Student</h1>
            <p class="mt-1 text-sm text-slate-600">Update the information for {{ $student->name }}.</p>
        </div>

        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-6 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            @csrf
            @method('PUT')
            @include('student.form')
            <div class="flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                    Update Student
                </button>
                <a href="{{ route('students.index') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2 sm:w-auto">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection

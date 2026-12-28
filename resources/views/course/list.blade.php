@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Courses</h1>
                <p class="mt-1 text-sm text-slate-600">Browse and manage the institute course catalogue.</p>
            </div>
            <a href="{{ route('courses.create') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                Create Course
            </a>
        </div>

        <div class="max-w-xl">
            <label for="course-search" class="block text-sm font-medium text-slate-700">Search courses</label>
            <input id="course-search" type="search" placeholder="Search by course name" class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            <p id="course-search-status" role="status" aria-live="polite" class="mt-2 min-h-5 text-sm text-slate-600"></p>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-600">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Duration</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Fee</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Difficulty</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Active</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-slate-100">
                        @forelse($courses as $course)
                            <tr class="transition-colors hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $course->duration }} weeks</td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ number_format((float) $course->fee, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $course->difficulty }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <a class="font-medium text-blue-700 underline-offset-2 hover:text-blue-800 hover:underline" href="{{ route('courses.show', $course) }}">View</a>
                                        <a class="font-medium text-blue-700 underline-offset-2 hover:text-blue-800 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a>
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-red-600 underline-offset-2 hover:text-red-700 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No courses found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const courseSearch = document.getElementById('course-search');
        const courseResults = document.getElementById('course-results');
        const courseSearchStatus = document.getElementById('course-search-status');
        const courseSearchUrl = @json(route('courses.search'));
        const courseShowUrl = @json(route('courses.show', ['course' => '__COURSE_ID__']));
        const courseEditUrl = @json(route('courses.edit', ['course' => '__COURSE_ID__']));
        const courseDeleteUrl = @json(route('courses.destroy', ['course' => '__COURSE_ID__']));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let courseSearchTimer;
        let courseSearchController;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            })[character]);
        }

        function buildCourseRow(course) {
            const id = encodeURIComponent(String(course.id));
            const showUrl = courseShowUrl.replace('__COURSE_ID__', id);
            const editUrl = courseEditUrl.replace('__COURSE_ID__', id);
            const deleteUrl = courseDeleteUrl.replace('__COURSE_ID__', id);

            return `
                <tr class="transition-colors hover:bg-slate-50">
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">${escapeHtml(Number(course.fee).toFixed(2))}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-3">
                        <a class="font-medium text-blue-700 underline-offset-2 hover:text-blue-800 hover:underline" href="${showUrl}">View</a>
                        <a class="font-medium text-blue-700 underline-offset-2 hover:text-blue-800 hover:underline" href="${editUrl}">Edit</a>
                        <form action="${deleteUrl}" method="POST" class="inline" onsubmit="return confirm('Delete this course?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="font-medium text-red-600 underline-offset-2 hover:text-red-700 hover:underline">Delete</button>
                        </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function loadCourses() {
            courseSearchController?.abort();
            courseSearchController = new AbortController();
            const params = new URLSearchParams({ search: courseSearch.value });

            try {
                const response = await fetch(`${courseSearchUrl}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: courseSearchController.signal
                });

                if (!response.ok) {
                    throw new Error(`Server returned ${response.status}.`);
                }

                const courses = await response.json();
                if (!Array.isArray(courses)) {
                    throw new Error('The server returned an invalid course list.');
                }

                courseResults.innerHTML = courses.length
                    ? courses.map(buildCourseRow).join('')
                    : '<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No courses found.</td></tr>';
                courseSearchStatus.textContent = `${courses.length} course${courses.length === 1 ? '' : 's'} found.`;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search failed:', error);
                courseResults.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-red-700">Unable to load courses. Please try again.</td></tr>';
                courseSearchStatus.textContent = `Course search failed: ${error.message}`;
            }
        }

        courseSearch.addEventListener('input', () => {
            clearTimeout(courseSearchTimer);
            courseSearchController?.abort();
            courseSearchTimer = setTimeout(loadCourses, 300);
        });
    </script>
@endsection

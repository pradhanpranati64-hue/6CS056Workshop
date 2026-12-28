@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}">Create Course</a>
    <label for="course-search">Search courses</label>
    <input id="course-search" type="search" placeholder="Search by course name">
    <p id="course-search-status" role="status" aria-live="polite"></p>
    <table border="1" cellpadding="10">
        <thead>
            <tr><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Active</th><th>Actions</th></tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format((float) $course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>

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
                <tr>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>${escapeHtml(Number(course.fee).toFixed(2))}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="${showUrl}">View</a>
                        <a href="${editUrl}">Edit</a>
                        <form action="${deleteUrl}" method="POST" style="display:inline" onsubmit="return confirm('Delete this course?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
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
                    : '<tr><td colspan="6">No courses found.</td></tr>';
                courseSearchStatus.textContent = `${courses.length} course${courses.length === 1 ? '' : 's'} found.`;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search failed:', error);
                courseResults.innerHTML = '<tr><td colspan="6">Unable to load courses. Please try again.</td></tr>';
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

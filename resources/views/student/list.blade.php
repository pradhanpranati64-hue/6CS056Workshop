@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Students</h1>
                <p class="mt-1 text-sm text-slate-600">Search and manage student records.</p>
            </div>
            <a href="{{ route('students.create') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                Create Student
            </a>
        </div>

        <div class="max-w-xl">
            <label for="student-search" class="block text-sm font-medium text-slate-700">Search students</label>
            <input id="student-search" type="search" placeholder="Search by name, email, or phone" class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            <p id="student-search-status" role="status" aria-live="polite" class="mt-2 min-h-5 text-sm text-slate-600"></p>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] border-collapse text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-600">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Email</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Phone</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-results" class="divide-y divide-slate-100">
                        <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Loading students...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex flex-col items-stretch justify-between gap-3 sm:flex-row sm:items-center">
            <button id="student-previous" type="button" disabled class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                Previous
            </button>
            <span id="student-page" aria-live="polite" class="text-center text-sm font-medium text-slate-600">Page 1 of 1</span>
            <button id="student-next" type="button" disabled class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                Next
            </button>
        </div>
    </div>

    <script>
        const studentSearch = document.getElementById('student-search');
        const studentResults = document.getElementById('student-results');
        const studentSearchStatus = document.getElementById('student-search-status');
        const studentPageLabel = document.getElementById('student-page');
        const previousButton = document.getElementById('student-previous');
        const nextButton = document.getElementById('student-next');
        const studentDataUrl = @json(route('students.data'));
        const studentShowUrl = @json(route('students.show', ['student' => '__STUDENT_ID__']));
        const studentEditUrl = @json(route('students.edit', ['student' => '__STUDENT_ID__']));
        const studentDeleteUrl = @json(route('students.destroy', ['student' => '__STUDENT_ID__']));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let currentPage = 1;
        let lastPage = 1;
        let studentSearchTimer;
        let studentRequestController;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            })[character]);
        }

        function buildStudentRow(student) {
            const id = encodeURIComponent(String(student.id));
            const showUrl = studentShowUrl.replace('__STUDENT_ID__', id);
            const editUrl = studentEditUrl.replace('__STUDENT_ID__', id);
            const deleteUrl = studentDeleteUrl.replace('__STUDENT_ID__', id);

            return `
                <tr class="transition-colors hover:bg-slate-50">
                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">${escapeHtml(student.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">${escapeHtml(student.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-600">${escapeHtml(student.phone)}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-3">
                        <a class="font-medium text-blue-700 underline-offset-2 hover:text-blue-800 hover:underline" href="${showUrl}">View</a>
                        <a class="font-medium text-blue-700 underline-offset-2 hover:text-blue-800 hover:underline" href="${editUrl}">Edit</a>
                        <form action="${deleteUrl}" method="POST" class="inline" onsubmit="return confirm('Delete this student?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="font-medium text-red-600 underline-offset-2 hover:text-red-700 hover:underline">Delete</button>
                        </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function loadStudents(page = 1) {
            studentRequestController?.abort();
            studentRequestController = new AbortController();
            const params = new URLSearchParams({
                search: studentSearch.value,
                page: String(page)
            });

            try {
                const response = await fetch(`${studentDataUrl}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: studentRequestController.signal
                });

                if (!response.ok) {
                    throw new Error(`Server returned ${response.status}.`);
                }

                const data = await response.json();
                if (!Array.isArray(data.students) || !Number.isInteger(data.current_page) || !Number.isInteger(data.last_page)) {
                    throw new Error('The server returned invalid student data.');
                }

                currentPage = data.current_page;
                lastPage = data.last_page;
                studentResults.innerHTML = data.students.length
                    ? data.students.map(buildStudentRow).join('')
                    : '<tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">No students found.</td></tr>';
                studentPageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
                previousButton.disabled = currentPage <= 1;
                nextButton.disabled = currentPage >= lastPage;
                studentSearchStatus.textContent = `${data.students.length} student${data.students.length === 1 ? '' : 's'} on this page.`;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student search failed:', error);
                studentResults.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-sm text-red-700">Unable to load students. Please try again.</td></tr>';
                studentSearchStatus.textContent = `Student search failed: ${error.message}`;
            }
        }

        studentSearch.addEventListener('input', () => {
            clearTimeout(studentSearchTimer);
            studentRequestController?.abort();
            studentSearchTimer = setTimeout(() => loadStudents(1), 300);
        });
        previousButton.addEventListener('click', () => loadStudents(currentPage - 1));
        nextButton.addEventListener('click', () => loadStudents(currentPage + 1));
        loadStudents();
    </script>
@endsection

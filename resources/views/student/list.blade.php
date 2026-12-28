@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>
    <a href="{{ route('students.create') }}">Create Student</a>
    <label for="student-search">Search students</label>
    <input id="student-search" type="search" placeholder="Search by name, email, or phone">
    <p id="student-search-status" role="status" aria-live="polite"></p>
    <table border="1" cellpadding="10">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
        </thead>
        <tbody id="student-results">
            <tr><td colspan="5">Loading students...</td></tr>
        </tbody>
    </table>
    <button id="student-previous" type="button" disabled>Previous</button>
    <span id="student-page" aria-live="polite">Page 1 of 1</span>
    <button id="student-next" type="button" disabled>Next</button>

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
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="${showUrl}">View</a>
                        <a href="${editUrl}">Edit</a>
                        <form action="${deleteUrl}" method="POST" style="display:inline" onsubmit="return confirm('Delete this student?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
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
                    : '<tr><td colspan="5">No students found.</td></tr>';
                studentPageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
                previousButton.disabled = currentPage <= 1;
                nextButton.disabled = currentPage >= lastPage;
                studentSearchStatus.textContent = `${data.students.length} student${data.students.length === 1 ? '' : 's'} on this page.`;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student search failed:', error);
                studentResults.innerHTML = '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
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

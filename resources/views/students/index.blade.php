@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h3 class="text-2xl font-bold tracking-tight text-slate-900">Students</h3>
                <p class="mt-1 text-sm text-slate-600">View, search and manage student records.</p>
            </div>
            <div class="flex-shrink-0">
                <a href="{{ route('students.create') }}" class="btn btn-primary w-full sm:w-auto">Add Student</a>
            </div>
        </div>

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="w-full sm:max-w-sm">
                    <label for="student-search" class="sr-only">Search students</label>
                    <input type="search" id="student-search" class="input" placeholder="Search students..."
                           aria-label="Search students">
                </div>
                <p class="text-sm text-slate-500">Search by name, email, or phone.</p>
            </div>

            <div class="table-wrap -mx-4 sm:mx-0">
                <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Date of Birth</th>
                                <th>Added On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="student-table-body">
                            {{-- Students will be loaded using Fetch API --}}
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="student-pagination" class="pagination">
                <span id="student-page" class="pagination-info">Page 1</span>
                <div class="pagination-links">
                    <button type="button" id="student-previous" class="btn btn-secondary btn-sm disabled" disabled>
                        Previous
                    </button>
                    <button type="button" id="student-next" class="btn btn-secondary btn-sm">
                        Next
                    </button>
                </div>
            </div>
        </section>
    </div>

    <script>
        const studentTableBody = document.querySelector('#student-table-body');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

        // Use Laravel's named routes so URLs include the deployed subdirectory prefix.
        const studentDataUrl = '{{ route('students.data') }}';
        const studentShowUrl = '{{ route('students.show', ['student' => '__STUDENT_ID__']) }}';
        const studentEditUrl = '{{ route('students.edit', ['student' => '__STUDENT_ID__']) }}';
        const studentDestroyUrl = '{{ route('students.destroy', ['student' => '__STUDENT_ID__']) }}';

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function studentUrl(template, id) {
            return template.replace('__STUDENT_ID__', encodeURIComponent(id));
        }

        function formatDate(value) {
            if (!value) {
                return '-';
            }
            const date = new Date(String(value).replace(/(\.\d{3})\d+/, '$1'));
            if (Number.isNaN(date.getTime())) {
                return '-';
            }
            return date.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                timeZone: 'UTC',
            });
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <p>No students found.</p>
                                <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">Add Student</a>
                            </div>
                        </td>
                    </tr>
                `;
            }

            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>${formatDate(student.date_of_birth)}</td>
                        <td>${formatDate(student.created_at)}</td>
                        <td>
                            <div class="record-actions">
                                <a href="${escapeHtml(studentUrl(studentShowUrl, student.id))}" class="btn btn-secondary btn-sm">View</a>
                                <a href="${escapeHtml(studentUrl(studentEditUrl, student.id))}" class="btn btn-warning btn-sm">Edit</a>
                                <form method="POST" action="${escapeHtml(studentUrl(studentDestroyUrl, student.id))}" class="delete-form"
                                      onsubmit="return confirm('Are you sure you want to delete this student?');">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            previousButton.classList.toggle('disabled', currentStudentPage === 1);

            nextButton.disabled = currentStudentPage === lastStudentPage;
            nextButton.classList.toggle('disabled', currentStudentPage === lastStudentPage);

            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value.trim();

            if (studentController !== null) {
                studentController.abort();
            }
            studentController = new AbortController();

            const params = new URLSearchParams();

            if (search !== '') {
                params.set('search', search);
            }
            params.set('page', String(page));

            const url = `${studentDataUrl}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <p>Something went wrong while loading students. Please try again.</p>
                            </div>
                        </td>
                    </tr>
                `;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(function () {
                currentStudentPage = 1;
                loadStudents(1);
            }, 300);
        });
    </script>
@endsection

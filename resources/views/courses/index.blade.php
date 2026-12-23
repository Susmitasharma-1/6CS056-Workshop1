@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h3 class="text-2xl font-bold tracking-tight text-slate-900">Courses</h3>
                <p class="mt-1 text-sm text-slate-600">View, search and manage course records.</p>
            </div>
            <div class="flex-shrink-0">
                <a href="{{ route('courses.create') }}" class="btn btn-success w-full sm:w-auto">Add Course</a>
            </div>
        </div>

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="w-full sm:max-w-sm">
                    <label for="course-search" class="sr-only">Search courses</label>
                    <input type="search" id="course-search" class="input" placeholder="Search by course name..."
                           aria-label="Search courses">
                </div>
                <p class="text-sm text-slate-500">Search by course name (live).</p>
            </div>

            <div class="table-wrap -mx-4 sm:mx-0">
                <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Duration</th>
                                <th>Fee</th>
                                <th>Difficulty</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="course-results">
                            @forelse ($courses as $course)
                                <tr>
                                    <td>{{ $course->id }}</td>
                                    <td>{{ $course->name }}</td>
                                    <td>{{ $course->duration }} weeks</td>
                                    <td>&pound;{{ number_format((float) $course->fee, 2) }}</td>
                                    <td>
                                        <span class="badge badge-{{ strtolower($course->difficulty) }}">{{ $course->difficulty }}</span>
                                    </td>
                                    <td>
                                        @if ($course->is_active)
                                            <span class="badge badge-active">Active</span>
                                        @else
                                            <span class="badge badge-inactive">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="record-actions">
                                            <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary btn-sm">View</a>
                                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form method="POST" action="{{ route('courses.destroy', $course) }}" class="delete-form"
                                                  onsubmit="return confirm('Are you sure you want to delete this course?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <p>No courses found.</p>
                                            <a href="{{ route('courses.create') }}" class="btn btn-success btn-sm">Add Course</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($courses->hasPages())
                <nav class="pagination" aria-label="Courses pagination">
                    <span class="pagination-info">
                        Page {{ $courses->currentPage() }} of {{ $courses->lastPage() }} &middot; {{ $courses->total() }} courses
                    </span>
                    <div class="pagination-links">
                        @if ($courses->onFirstPage())
                            <span class="btn btn-secondary btn-sm disabled">Previous</span>
                        @else
                            <a href="{{ $courses->previousPageUrl() }}" class="btn btn-secondary btn-sm">Previous</a>
                        @endif

                        @if ($courses->hasMorePages())
                            <a href="{{ $courses->nextPageUrl() }}" class="btn btn-secondary btn-sm">Next</a>
                        @else
                            <span class="btn btn-secondary btn-sm disabled">Next</span>
                        @endif
                    </div>
                </nav>
            @endif
        </section>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        let searchTimeout = null;
        let courseController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function buildTableRow(course) {
            const difficultyClass = escapeHtml(String(course.difficulty ?? '').toLowerCase());
            const statusBadge = course.is_active
                ? '<span class="badge badge-active">Active</span>'
                : '<span class="badge badge-inactive">Inactive</span>';

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>&pound;${Number(course.fee).toFixed(2)}</td>
                    <td>
                        <span class="badge badge-${difficultyClass}">${escapeHtml(course.difficulty)}</span>
                    </td>
                    <td>${statusBadge}</td>
                    <td>
                        <div class="record-actions">
                            <a href="/courses/${encodeURIComponent(course.id)}" class="btn btn-secondary btn-sm">View</a>
                            <a href="/courses/${encodeURIComponent(course.id)}/edit" class="btn btn-warning btn-sm">Edit</a>
                            <form method="POST" action="/courses/${encodeURIComponent(course.id)}" class="delete-form"
                                  onsubmit="return confirm('Are you sure you want to delete this course?');">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        function showCourseMessage(message) {
            courseResults.innerHTML = `
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <p>${escapeHtml(message)}</p>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseController !== null) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    signal: courseController.signal,
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <p>No courses found.</p>
                                    <a href="{{ route('courses.create') }}" class="btn btn-success btn-sm">Add Course</a>
                                </div>
                            </td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                showCourseMessage('Something went wrong while searching courses. Please try again.');
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const searchValue = this.value;
            searchTimeout = setTimeout(function () {
                searchCourses(searchValue);
            }, 300);
        });
    </script>
@endsection

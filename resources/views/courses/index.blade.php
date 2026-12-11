@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="page-header">
        <div>
            <h3>Courses</h3>
            <p>View, search and manage course records.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('courses.create') }}" class="btn btn-success">Add Course</a>
        </div>
    </div>

    <section class="card">
        <form method="GET" action="{{ route('courses.index') }}" class="search-bar">
            <input type="search" name="search" class="input" placeholder="Search by name, description or difficulty..."
                   value="{{ $search }}" aria-label="Search courses">
            <button type="submit" class="btn btn-primary">Search</button>
            @if ($search !== '')
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">Clear</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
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
                <tbody>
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
@endsection

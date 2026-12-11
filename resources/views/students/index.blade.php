@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="page-header">
        <div>
            <h3>Students</h3>
            <p>View, search and manage student records.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
        </div>
    </div>

    <section class="card">
        <form method="GET" action="{{ route('students.index') }}" class="search-bar">
            <input type="search" name="search" class="input" placeholder="Search by name, email or phone..."
                   value="{{ $search }}" aria-label="Search students">
            <button type="submit" class="btn btn-primary">Search</button>
            @if ($search !== '')
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Clear</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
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
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>{{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : '-' }}</td>
                            <td>{{ $student->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="record-actions">
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-secondary btn-sm">View</a>
                                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('students.destroy', $student) }}" class="delete-form"
                                          onsubmit="return confirm('Are you sure you want to delete this student?');">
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
                                    <p>No students found.</p>
                                    <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">Add Student</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <nav class="pagination" aria-label="Students pagination">
                <span class="pagination-info">
                    Page {{ $students->currentPage() }} of {{ $students->lastPage() }} &middot; {{ $students->total() }} students
                </span>
                <div class="pagination-links">
                    @if ($students->onFirstPage())
                        <span class="btn btn-secondary btn-sm disabled">Previous</span>
                    @else
                        <a href="{{ $students->previousPageUrl() }}" class="btn btn-secondary btn-sm">Previous</a>
                    @endif

                    @if ($students->hasMorePages())
                        <a href="{{ $students->nextPageUrl() }}" class="btn btn-secondary btn-sm">Next</a>
                    @else
                        <span class="btn btn-secondary btn-sm disabled">Next</span>
                    @endif
                </div>
            </nav>
        @endif
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <div>
            <h3>Dashboard</h3>
            <p>Overview of students and courses at the training institute.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
            <a href="{{ route('courses.create') }}" class="btn btn-success">Add Course</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <p class="stat-label">Total Students</p>
            <p class="stat-value">{{ $totalStudents }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Total Courses</p>
            <p class="stat-value">{{ $totalCourses }}</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <section class="card">
            <h4>Recently Added Students</h4>

            @if ($recentStudents->isEmpty())
                <p class="empty-text">No students have been added yet.</p>
            @else
                <ul class="recent-list">
                    @foreach ($recentStudents as $student)
                        <li>
                            <span class="recent-name">{{ $student->name }}</span>
                            <span class="recent-meta">{{ $student->email }} &middot; Added {{ $student->created_at->format('d M Y') }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="form-actions">
                <a href="{{ route('students.index') }}" class="btn btn-secondary btn-sm">View All Students</a>
                <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">Add Student</a>
            </div>
        </section>

        <section class="card">
            <h4>Recently Added Courses</h4>

            @if ($recentCourses->isEmpty())
                <p class="empty-text">No courses have been added yet.</p>
            @else
                <ul class="recent-list">
                    @foreach ($recentCourses as $course)
                        <li>
                            <span class="recent-name">{{ $course->name }}</span>
                            <span class="recent-meta">
                                {{ $course->duration }} weeks &middot; &pound;{{ number_format((float) $course->fee, 2) }} &middot; {{ $course->difficulty }}
                                &middot; Added {{ $course->created_at->format('d M Y') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="form-actions">
                <a href="{{ route('courses.index') }}" class="btn btn-secondary btn-sm">View All Courses</a>
                <a href="{{ route('courses.create') }}" class="btn btn-success btn-sm">Add Course</a>
            </div>
        </section>
    </div>
@endsection

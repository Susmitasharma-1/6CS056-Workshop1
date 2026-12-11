@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="page-header">
        <div>
            <h3>Course Details</h3>
            <p>Details for {{ $course->name }}.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">Edit Course</a>
            <form method="POST" action="{{ route('courses.destroy', $course) }}" class="delete-form"
                  onsubmit="return confirm('Are you sure you want to delete this course?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>

    <section class="card">
        <dl class="detail-list">
            <dt>ID</dt>
            <dd>{{ $course->id }}</dd>

            <dt>Name</dt>
            <dd>{{ $course->name }}</dd>

            <dt>Description</dt>
            <dd>{{ $course->description ?? '-' }}</dd>

            <dt>Duration</dt>
            <dd>{{ $course->duration }} weeks</dd>

            <dt>Fee</dt>
            <dd>&pound;{{ number_format((float) $course->fee, 2) }}</dd>

            <dt>Difficulty</dt>
            <dd>
                <span class="badge badge-{{ strtolower($course->difficulty) }}">{{ $course->difficulty }}</span>
            </dd>

            <dt>Status</dt>
            <dd>
                @if ($course->is_active)
                    <span class="badge badge-active">Active</span>
                @else
                    <span class="badge badge-inactive">Inactive</span>
                @endif
            </dd>

            <dt>Created At</dt>
            <dd>{{ $course->created_at->format('d M Y H:i') }}</dd>

            <dt>Updated At</dt>
            <dd>{{ $course->updated_at->format('d M Y H:i') }}</dd>
        </dl>

        <div class="form-actions">
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">Edit Course</a>
        </div>
    </section>
@endsection

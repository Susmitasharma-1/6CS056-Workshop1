@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="page-header">
        <div>
            <h3>Student Details</h3>
            <p>Details for {{ $student->name }}.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit Student</a>
            <form method="POST" action="{{ route('students.destroy', $student) }}" class="delete-form"
                  onsubmit="return confirm('Are you sure you want to delete this student?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>

    <section class="card">
        <dl class="detail-list">
            <dt>ID</dt>
            <dd>{{ $student->id }}</dd>

            <dt>Name</dt>
            <dd>{{ $student->name }}</dd>

            <dt>Email</dt>
            <dd>{{ $student->email }}</dd>

            <dt>Phone</dt>
            <dd>{{ $student->phone }}</dd>

            <dt>Address</dt>
            <dd>{{ $student->address ?? '-' }}</dd>

            <dt>Date of Birth</dt>
            <dd>{{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : '-' }}</dd>

            <dt>Age</dt>
            <dd>{{ $student->age !== null ? $student->age.' years' : '-' }}</dd>

            <dt>Created At</dt>
            <dd>{{ $student->created_at->format('d M Y H:i') }}</dd>

            <dt>Updated At</dt>
            <dd>{{ $student->updated_at->format('d M Y H:i') }}</dd>
        </dl>

        <div class="form-actions">
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
            <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit Student</a>
        </div>
    </section>
@endsection

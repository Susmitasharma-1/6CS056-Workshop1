@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h3 class="text-2xl font-bold tracking-tight text-slate-900">Student Details</h3>
                <p class="mt-1 text-sm text-slate-600">Details for <span class="font-medium text-slate-800">{{ $student->name }}</span>.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('students.edit', $student) }}" class="btn btn-warning w-full sm:w-auto">Edit Student</a>
                <form method="POST" action="{{ route('students.destroy', $student) }}" class="delete-form"
                      onsubmit="return confirm('Are you sure you want to delete this student?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-full sm:w-auto">Delete</button>
                </form>
            </div>
        </div>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h4 class="text-lg font-semibold text-slate-900">Student Information</h4>
                <p class="mt-1 text-sm text-slate-500">Personal and enrollment details for this student.</p>
            </div>

            <dl class="grid grid-cols-1 gap-x-6 gap-y-6 px-6 py-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-slate-500">ID</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $student->id }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Name</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $student->name }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Email</dt>
                    <dd class="mt-1 break-words text-sm text-slate-900">{{ $student->email }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Phone</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $student->phone }}</dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-slate-500">Address</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $student->address ?? '-' }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Date of Birth</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : '-' }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Age</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $student->age !== null ? $student->age.' years' : '-' }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Created At</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $student->created_at->format('d M Y H:i') }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Updated At</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $student->updated_at->format('d M Y H:i') }}</dd>
                </div>
            </dl>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end">
                <a href="{{ route('students.index') }}" class="btn btn-secondary w-full sm:w-auto">Back to Students</a>
                <a href="{{ route('students.edit', $student) }}" class="btn btn-warning w-full sm:w-auto">Edit Student</a>
            </div>
        </section>
    </div>
@endsection

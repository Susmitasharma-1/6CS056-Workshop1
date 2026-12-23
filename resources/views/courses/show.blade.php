@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h3 class="text-2xl font-bold tracking-tight text-slate-900">Course Details</h3>
                <p class="mt-1 text-sm text-slate-600">Details for <span class="font-medium text-slate-800">{{ $course->name }}</span>.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning w-full sm:w-auto">Edit Course</a>
                <form method="POST" action="{{ route('courses.destroy', $course) }}" class="delete-form"
                      onsubmit="return confirm('Are you sure you want to delete this course?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-full sm:w-auto">Delete</button>
                </form>
            </div>
        </div>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h4 class="text-lg font-semibold text-slate-900">Course Information</h4>
                <p class="mt-1 text-sm text-slate-500">Key details and status for this course.</p>
            </div>

            <dl class="grid grid-cols-1 gap-x-6 gap-y-6 px-6 py-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-slate-500">ID</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $course->id }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Name</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $course->name }}</dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-slate-500">Description</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $course->description ?? '-' }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Duration</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $course->duration }} weeks</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Fee</dt>
                    <dd class="mt-1 text-sm text-slate-900">&pound;{{ number_format((float) $course->fee, 2) }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Difficulty</dt>
                    <dd class="mt-1">
                        <span class="badge badge-{{ strtolower($course->difficulty) }}">{{ $course->difficulty }}</span>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Status</dt>
                    <dd class="mt-1">
                        @if ($course->is_active)
                            <span class="badge badge-active">Active</span>
                        @else
                            <span class="badge badge-inactive">Inactive</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Created At</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $course->created_at->format('d M Y H:i') }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-slate-500">Updated At</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $course->updated_at->format('d M Y H:i') }}</dd>
                </div>
            </dl>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end">
                <a href="{{ route('courses.index') }}" class="btn btn-secondary w-full sm:w-auto">Back to Courses</a>
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning w-full sm:w-auto">Edit Course</a>
            </div>
        </section>
    </div>
@endsection

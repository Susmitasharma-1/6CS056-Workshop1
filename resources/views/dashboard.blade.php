@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h3 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h3>
                <p class="mt-1 text-sm text-slate-600">Overview of students and courses at the training institute.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('students.create') }}" class="btn btn-primary w-full sm:w-auto">Add Student</a>
                <a href="{{ route('courses.create') }}" class="btn btn-success w-full sm:w-auto">Add Course</a>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Students</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalStudents }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Courses</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalCourses }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h4 class="text-lg font-semibold text-slate-900">Recently Added Students</h4>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">Latest 5</span>
                </div>

                @if ($recentStudents->isEmpty())
                    <p class="text-sm text-slate-500">No students have been added yet.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($recentStudents as $student)
                            <li class="py-3 first:pt-0 last:pb-0">
                                <p class="font-medium text-slate-900">{{ $student->name }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $student->email }} &middot; Added {{ $student->created_at->format('d M Y') }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="mt-5 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row">
                    <a href="{{ route('students.index') }}" class="btn btn-secondary btn-sm w-full sm:w-auto">View All Students</a>
                    <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm w-full sm:w-auto">Add Student</a>
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h4 class="text-lg font-semibold text-slate-900">Recently Added Courses</h4>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">Latest 5</span>
                </div>

                @if ($recentCourses->isEmpty())
                    <p class="text-sm text-slate-500">No courses have been added yet.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($recentCourses as $course)
                            <li class="py-3 first:pt-0 last:pb-0">
                                <p class="font-medium text-slate-900">{{ $course->name }}</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $course->duration }} weeks &middot; &pound;{{ number_format((float) $course->fee, 2) }} &middot; {{ $course->difficulty }}
                                    &middot; Added {{ $course->created_at->format('d M Y') }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="mt-5 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row">
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary btn-sm w-full sm:w-auto">View All Courses</a>
                    <a href="{{ route('courses.create') }}" class="btn btn-success btn-sm w-full sm:w-auto">Add Course</a>
                </div>
            </section>
        </div>
    </div>
@endsection

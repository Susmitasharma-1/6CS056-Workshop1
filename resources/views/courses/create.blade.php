@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
    <div class="space-y-6">
        <div>
            <h3 class="text-2xl font-bold tracking-tight text-slate-900">Add Course</h3>
            <p class="mt-1 text-sm text-slate-600">Enter the details for a new course.</p>
        </div>

        <section class="mx-auto max-w-4xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @include('partials.errors')

            <form method="POST" action="{{ route('courses.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="field sm:col-span-2">
                        <label for="name">Name <span class="optional">*</span></label>
                        <input type="text" id="name" name="name" class="input @error('name') input-error @enderror"
                               value="{{ old('name') }}" placeholder="Enter course name">
                        @error('name')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field sm:col-span-2">
                        <label for="description">Description <span class="optional">(optional)</span></label>
                        <textarea id="description" name="description" rows="4" class="input @error('description') input-error @enderror"
                                  placeholder="Enter course description">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="duration">Duration (weeks) <span class="optional">*</span></label>
                        <input type="number" id="duration" name="duration" min="1" step="1"
                               class="input @error('duration') input-error @enderror"
                               value="{{ old('duration') }}" placeholder="e.g. 12">
                        @error('duration')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="fee">Fee <span class="optional">*</span></label>
                        <input type="number" id="fee" name="fee" min="0" step="0.01"
                               class="input @error('fee') input-error @enderror"
                               value="{{ old('fee') }}" placeholder="e.g. 499.99">
                        @error('fee')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="difficulty">Difficulty <span class="optional">*</span></label>
                        <select id="difficulty" name="difficulty" class="input @error('difficulty') input-error @enderror">
                            <option value="">Select difficulty</option>
                            @foreach ($difficultyLevels as $level)
                                <option value="{{ $level }}" @selected(old('difficulty') === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                        @error('difficulty')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field flex items-end">
                        <div class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                            <input type="hidden" name="is_active" value="0">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" id="is_active" name="is_active" value="1"
                                       class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 @error('is_active') input-error @enderror"
                                       @checked(old('is_active', '1') == '1')>
                                <label for="is_active" class="mb-0 text-sm font-medium text-slate-700">Course is active</label>
                            </div>
                            @error('is_active')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary w-full sm:w-auto">Cancel</a>
                    <button type="submit" class="btn btn-primary w-full sm:w-auto">Save Course</button>
                </div>
            </form>
        </section>
    </div>
@endsection

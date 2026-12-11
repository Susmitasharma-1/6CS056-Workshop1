@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="page-header">
        <div>
            <h3>Edit Course</h3>
            <p>Update the details for {{ $course->name }}.</p>
        </div>
    </div>

    <section class="card form-card">
        @include('partials.errors')

        <form method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field field-full">
                    <label for="name">Name <span class="optional">*</span></label>
                    <input type="text" id="name" name="name" class="input @error('name') input-error @enderror"
                           value="{{ old('name', $course->name) }}" placeholder="Enter course name">
                    @error('name')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field field-full">
                    <label for="description">Description <span class="optional">(optional)</span></label>
                    <textarea id="description" name="description" class="input @error('description') input-error @enderror"
                              placeholder="Enter course description">{{ old('description', $course->description) }}</textarea>
                    @error('description')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="duration">Duration (weeks) <span class="optional">*</span></label>
                    <input type="number" id="duration" name="duration" min="1" step="1"
                           class="input @error('duration') input-error @enderror"
                           value="{{ old('duration', $course->duration) }}" placeholder="e.g. 12">
                    @error('duration')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="fee">Fee <span class="optional">*</span></label>
                    <input type="number" id="fee" name="fee" min="0" step="0.01"
                           class="input @error('fee') input-error @enderror"
                           value="{{ old('fee', $course->fee) }}" placeholder="e.g. 499.99">
                    @error('fee')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="difficulty">Difficulty <span class="optional">*</span></label>
                    <select id="difficulty" name="difficulty" class="input @error('difficulty') input-error @enderror">
                        <option value="">Select difficulty</option>
                        @foreach ($difficultyLevels as $level)
                            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>
                        @endforeach
                    </select>
                    @error('difficulty')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field checkbox-field">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           class="@error('is_active') input-error @enderror"
                           @checked(old('is_active', $course->is_active))>
                    <label for="is_active">Course is active</label>
                    @error('is_active')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Course</button>
                <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </section>
@endsection

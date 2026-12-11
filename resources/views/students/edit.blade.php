@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="page-header">
        <div>
            <h3>Edit Student</h3>
            <p>Update the details for {{ $student->name }}.</p>
        </div>
    </div>

    <section class="card form-card">
        @include('partials.errors')

        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field">
                    <label for="name">Name <span class="optional">*</span></label>
                    <input type="text" id="name" name="name" class="input @error('name') input-error @enderror"
                           value="{{ old('name', $student->name) }}" placeholder="Enter full name">
                    @error('name')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Email <span class="optional">*</span></label>
                    <input type="email" id="email" name="email" class="input @error('email') input-error @enderror"
                           value="{{ old('email', $student->email) }}" placeholder="Enter email address">
                    @error('email')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="phone">Phone <span class="optional">*</span></label>
                    <input type="text" id="phone" name="phone" class="input @error('phone') input-error @enderror"
                           value="{{ old('phone', $student->phone) }}" placeholder="Enter phone number">
                    @error('phone')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="date_of_birth">Date of Birth <span class="optional">(optional)</span></label>
                    <input type="date" id="date_of_birth" name="date_of_birth"
                           class="input @error('date_of_birth') input-error @enderror"
                           value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}">
                    @error('date_of_birth')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field field-full">
                    <label for="address">Address <span class="optional">(optional)</span></label>
                    <textarea id="address" name="address" class="input @error('address') input-error @enderror"
                              placeholder="Enter address">{{ old('address', $student->address) }}</textarea>
                    @error('address')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </section>
@endsection

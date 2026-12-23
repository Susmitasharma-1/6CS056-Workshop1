@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
    <div class="space-y-6">
        <div>
            <h3 class="text-2xl font-bold tracking-tight text-slate-900">Add Student</h3>
            <p class="mt-1 text-sm text-slate-600">Enter the details for a new student.</p>
        </div>

        <section class="mx-auto max-w-4xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @include('partials.errors')

            <form method="POST" action="{{ route('students.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="field">
                        <label for="name">Name <span class="optional">*</span></label>
                        <input type="text" id="name" name="name" class="input @error('name') input-error @enderror"
                               value="{{ old('name') }}" placeholder="Enter full name">
                        @error('name')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="email">Email <span class="optional">*</span></label>
                        <input type="email" id="email" name="email" class="input @error('email') input-error @enderror"
                               value="{{ old('email') }}" placeholder="Enter email address">
                        @error('email')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="phone">Phone <span class="optional">*</span></label>
                        <input type="text" id="phone" name="phone" class="input @error('phone') input-error @enderror"
                               value="{{ old('phone') }}" placeholder="Enter phone number">
                        @error('phone')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="date_of_birth">Date of Birth <span class="optional">(optional)</span></label>
                        <input type="date" id="date_of_birth" name="date_of_birth"
                               class="input @error('date_of_birth') input-error @enderror"
                               value="{{ old('date_of_birth') }}">
                        @error('date_of_birth')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field sm:col-span-2">
                        <label for="address">Address <span class="optional">(optional)</span></label>
                        <textarea id="address" name="address" rows="4" class="input @error('address') input-error @enderror"
                                  placeholder="Enter address">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('students.index') }}" class="btn btn-secondary w-full sm:w-auto">Cancel</a>
                    <button type="submit" class="btn btn-primary w-full sm:w-auto">Save Student</button>
                </div>
            </form>
        </section>
    </div>
@endsection

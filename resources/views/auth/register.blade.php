@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 text-center">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Get started</p>
            <h3 class="mt-2 text-2xl font-bold text-slate-900">Create your account</h3>
            <p class="mt-2 text-sm text-slate-600">Register a new user for the Training Institute Management System.</p>
        </div>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @include('partials.errors')

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="field sm:col-span-2">
                        <label for="name">Name <span class="optional">*</span></label>
                        <input type="text" id="name" name="name" class="input @error('name') input-error @enderror"
                               value="{{ old('name') }}" placeholder="Enter your full name" autocomplete="name">
                        @error('name')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field sm:col-span-2">
                        <label for="email">Email <span class="optional">*</span></label>
                        <input type="email" id="email" name="email" class="input @error('email') input-error @enderror"
                               value="{{ old('email') }}" placeholder="Enter your email address" autocomplete="email">
                        @error('email')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Password <span class="optional">*</span></label>
                        <input type="password" id="password" name="password" class="input @error('password') input-error @enderror"
                               placeholder="Enter a password" autocomplete="new-password">
                        @error('password')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password_confirmation">Confirm Password <span class="optional">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="input @error('password_confirmation') input-error @enderror"
                               placeholder="Repeat your password" autocomplete="new-password">
                        @error('password_confirmation')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                    <button type="submit" class="btn btn-primary w-full sm:w-auto">Register</button>
                    <a href="{{ route('login') }}" class="btn btn-secondary w-full sm:w-auto">Already registered? Login</a>
                </div>
            </form>
        </section>
    </div>
@endsection

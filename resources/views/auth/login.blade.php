@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="mb-6 text-center">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Welcome back</p>
            <h3 class="mt-2 text-2xl font-bold text-slate-900">Login to your account</h3>
            <p class="mt-2 text-sm text-slate-600">Sign in to the Training Institute Management System.</p>
        </div>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @include('partials.errors')

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div class="field">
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
                           placeholder="Enter your password" autocomplete="current-password">
                    @error('password')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                    <button type="submit" class="btn btn-primary w-full sm:w-auto">Login</button>
                    <a href="{{ route('register') }}" class="btn btn-secondary w-full sm:w-auto">Create an account</a>
                </div>
            </form>
        </section>
    </div>
@endsection

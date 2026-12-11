@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="page-header">
        <div>
            <h3>Register</h3>
            <p>Create a new user account.</p>
        </div>
    </div>

    <section class="card form-card">
        @include('partials.errors')

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-grid">
                <div class="field field-full">
                    <label for="name">Name <span class="optional">*</span></label>
                    <input type="text" id="name" name="name" class="input @error('name') input-error @enderror"
                           value="{{ old('name') }}" placeholder="Enter your full name" autocomplete="name">
                    @error('name')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field field-full">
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

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Register</button>
                <a href="{{ route('login') }}" class="btn btn-secondary">Already registered? Login</a>
            </div>
        </form>
    </section>
@endsection

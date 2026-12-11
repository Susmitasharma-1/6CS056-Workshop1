@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="page-header">
        <div>
            <h3>Login</h3>
            <p>Sign in to the Training Institute Management System.</p>
        </div>
    </div>

    <section class="card form-card">
        @include('partials.errors')

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-grid">
                <div class="field field-full">
                    <label for="email">Email <span class="optional">*</span></label>
                    <input type="email" id="email" name="email" class="input @error('email') input-error @enderror"
                           value="{{ old('email') }}" placeholder="Enter your email address" autocomplete="email">
                    @error('email')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field field-full">
                    <label for="password">Password <span class="optional">*</span></label>
                    <input type="password" id="password" name="password" class="input @error('password') input-error @enderror"
                           placeholder="Enter your password" autocomplete="current-password">
                    @error('password')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Login</button>
                <a href="{{ route('register') }}" class="btn btn-secondary">Create an account</a>
            </div>
        </form>
    </section>
@endsection

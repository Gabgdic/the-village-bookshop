@extends('layouts.auth')

@section('page-title', 'Create your account')
@section('heading', 'Sign Up')
@section('intro', 'Create an account and settle in among the stories.')

@section('form')
    <form class="auth-form" method="POST" action="{{ route('register') }}" data-register-form>
        @csrf

        <div class="form-field">
            <label for="name">Name</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                autocomplete="name"
                maxlength="255"
                required
                autofocus
                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
            >
            @error('name')
                <p class="form-error" id="name-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="email">Email address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="email"
                maxlength="255"
                required
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
            >
            @error('email')
                <p class="form-error" id="email-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="password">Password</label>
            <div class="password-input-wrap">
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                    @error('password')
                        aria-invalid="true"
                        aria-describedby="password-guidance password-strength-label password-rules password-error"
                    @else
                        aria-describedby="password-guidance password-strength-label password-rules"
                    @enderror
                >
                <button
                    class="password-toggle"
                    type="button"
                    data-password-toggle
                    data-show-label="Show"
                    data-hide-label="Hide"
                    aria-controls="password"
                    aria-label="Show password"
                    aria-pressed="false"
                >Show</button>
            </div>
            <small class="field-hint" id="password-guidance">Use all four requirements to make a strong password.</small>
            <div class="password-strength" data-password-strength data-strength="empty">
                <div
                    class="password-strength-meter"
                    role="progressbar"
                    aria-label="Password strength"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-valuenow="0"
                    aria-valuetext="Enter a password"
                    data-password-meter
                >
                    <span class="password-strength-fill"></span>
                </div>
                <p class="password-strength-label" id="password-strength-label" data-password-strength-label aria-live="polite">Enter a password</p>
            </div>
            <ul class="password-rules" id="password-rules" data-password-rules aria-label="Password requirements">
                <li class="password-rule" data-password-rule="length"><span class="password-rule-icon" aria-hidden="true"></span>At least 8 characters</li>
                <li class="password-rule" data-password-rule="uppercase"><span class="password-rule-icon" aria-hidden="true"></span>One uppercase letter</li>
                <li class="password-rule" data-password-rule="number"><span class="password-rule-icon" aria-hidden="true"></span>One number</li>
                <li class="password-rule" data-password-rule="special"><span class="password-rule-icon" aria-hidden="true"></span>One special character</li>
            </ul>
            @error('password')
                <p class="form-error" id="password-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="password_confirmation">Confirm password</label>
            <div class="password-input-wrap">
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
                <button
                    class="password-toggle"
                    type="button"
                    data-password-toggle
                    data-show-label="Show"
                    data-hide-label="Hide"
                    aria-controls="password_confirmation"
                    aria-label="Show confirm password"
                    aria-pressed="false"
                >Show</button>
            </div>
        </div>

        <button class="button button-primary auth-submit" type="submit">Create account</button>
    </form>
@endsection

@section('switch')
    Already have an account? <a href="{{ route('login') }}">Sign in</a>
@endsection

@extends('layouts.auth')

@section('page-title', 'Sign in')
@section('heading', 'Sign In')
@section('intro', 'Sign in to your Village Bookshop account.')

@section('form')
    <form class="auth-form" method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-field">
            <label for="email">Email address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
            >
            @error('email')
                <p class="form-error" id="email-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="password">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
            >
            @error('password')
                <p class="form-error" id="password-error">{{ $message }}</p>
            @enderror
        </div>

        <label class="remember-option" for="remember">
            <input id="remember" name="remember" type="checkbox" value="1">
            <span>Keep me signed in</span>
        </label>

        <button class="button button-primary auth-submit" type="submit">Sign in</button>
    </form>
@endsection

@section('switch')
    New to the bookshop? <a href="{{ route('register') }}">Create an account</a>
@endsection

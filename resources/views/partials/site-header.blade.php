<header class="site-header animate-fade-up">
    <a class="brand" href="{{ route('home') }}" aria-label="The Village Bookshop home">
        <img class="brand-logo" src="{{ asset('images/Logo.jpeg') }}" alt="" aria-hidden="true">
        <span class="brand-copy">
            <span class="brand-name">The Village Bookshop</span>
            <span class="brand-tagline">Where learning never ceases to grow</span>
        </span>
    </a>
    <nav class="auth-actions" aria-label="Account">
        @guest
            <a class="auth-signin" href="{{ route('login') }}">Sign in</a>
            <a class="auth-register" href="{{ route('register') }}">Register</a>
        @else
            <span class="auth-welcome">Hi, {{ auth()->user()->name }}</span>
            <form class="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="auth-signin" type="submit">Sign out</button>
            </form>
        @endguest
    </nav>
</header>

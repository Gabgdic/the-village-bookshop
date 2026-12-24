<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#faf8ff">
        <meta name="description" content="Thoughtful reads and friendly recommendations at The Village Bookshop.">
        <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">

        <title>The Village Bookshop</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|playfair-display:500,600,700" rel="stylesheet">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body>
        <div class="site-shell" id="top">
            @include('partials.site-header')

            <main>
                <section class="hero" aria-labelledby="hero-title">
                    <div class="hero-art">
                        <img
                            class="hero-photo"
                            src="https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&amp;fit=crop&amp;w=1000&amp;q=80"
                            alt=""
                            aria-hidden="true"
                            width="1000"
                            height="667"
                            fetchpriority="high"
                        >
                    </div>
                    <div class="hero-copy animate-fade-up-late">
                        <p class="eyebrow"><span class="eyebrow-dot"></span>Affordable Secondhand Books</p>
                        <h1 id="hero-title">A little home<br>for <span>big stories.</span></h1>
                        <p class="hero-description">Stories worth revisiting, staff picks worth trusting, and shelves made for lingering.</p>
                        @guest
                            <a class="button button-primary" href="{{ route('register') }}">
                                Create your account
                                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 12 12 4M5 4h7v7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        @else
                            <p class="hero-note">You’re signed in as {{ auth()->user()->name }}.</p>
                        @endguest
                    </div>

                </section>
            </main>
        </div>
    </body>
</html>

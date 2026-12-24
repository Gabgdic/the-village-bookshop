<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#faf8ff">
        <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
        <title>@yield('page-title') | The Village Bookshop</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|playfair-display:500,600,700" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="error-page">
        <div class="site-shell error-shell">
            @include('partials.site-header')

            <main class="error-main">
                <section class="error-card" aria-labelledby="error-title">
                    <p class="error-code">@yield('status')</p>
                    <p class="error-eyebrow">@yield('eyebrow')</p>
                    <h1 id="error-title">@yield('heading')</h1>
                    <p class="error-message">@yield('message')</p>
                    <a class="button button-primary" href="{{ route('home') }}">Return to the bookshop</a>
                </section>
            </main>
        </div>
    </body>
</html>

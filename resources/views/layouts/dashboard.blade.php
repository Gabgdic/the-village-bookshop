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
    <body>
        <div class="site-shell dashboard-shell">
            @include('partials.site-header')

            <main class="dashboard-main">
                <section class="dashboard-card" aria-labelledby="dashboard-title">
                    @yield('content')
                </section>
            </main>
        </div>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bh-guest font-sans antialiased">
        <main class="bh-auth-shell">
            <aside class="bh-auth-story">
                <a href="{{ url('/') }}" class="bh-brand"><x-application-logo class="bh-logo" /><span>BaryoHub<small>Community services portal</small></span></a>
                <div class="bh-story-copy">
                    <span class="bh-kicker">BUILT FOR OUR COMMUNITY</span>
                    <h1>Barangay services,<br>closer to home.</h1>
                    <p>Request documents, follow your applications, and stay connected with your barangay in one convenient place.</p>
                    <div class="bh-story-features"><span>✓ Online document requests</span><span>✓ Convenient request tracking</span><span>✓ Community announcements</span></div>
                </div>
                <p class="bh-story-footer">BaryoHub · Cebu City · Capstone project</p>
            </aside>
            <section class="bh-auth-main">
                <a href="{{ url('/') }}" class="bh-back">← Back to home</a>
                <div class="bh-auth-card">{{ $slot }}</div>
                <p class="bh-auth-footer">BaryoHub · Barangay information and resident services</p>
            </section>
        </main>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BaryoHub | Community services portal</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bh-welcome font-sans antialiased">
    <div class="bh-welcome-shell">
        <header class="bh-welcome-nav">
            <a class="bh-brand" href="{{ url('/') }}"><x-application-logo class="bh-logo" /><span>BaryoHub<small>Community services portal</small></span></a>
            <nav aria-label="Account navigation" class="flex flex-wrap gap-2">
                @auth
                    <a class="bh-cta" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="bh-cta bh-cta-outline" href="{{ route('login') }}">Sign in</a>
                    @if (Route::has('register'))<a class="bh-cta" href="{{ route('register') }}">Create account</a>@endif
                @endauth
            </nav>
        </header>
        <main>
            <section class="bh-landing-hero bh-hero">
                <div>
                    <span class="bh-kicker">CEBU CITY · RESIDENT SERVICES</span>
                    <h1>Community first.<br>Services made simpler.</h1>
                    <p>One place to request barangay documents, track applications, manage your resident information and stay informed.</p>
                    <div class="bh-landing-actions">
                        @auth
                            <a class="bh-cta bh-cta-light" href="{{ route('dashboard') }}">Open your dashboard →</a>
                        @else
                            @if (Route::has('register'))<a class="bh-cta bh-cta-light" href="{{ route('register') }}">Get started →</a>@endif
                            <a class="bh-cta bh-cta-outline" href="{{ route('login') }}">Sign in</a>
                        @endauth
                    </div>
                </div>
                <div class="bh-landing-panel">
                    <p class="bh-kicker">YOUR DIGITAL BARANGAY</p>
                    <div><strong>01 · Request</strong><p>Apply for documents online.</p></div>
                    <div><strong>02 · Track</strong><p>Follow the progress of your application.</p></div>
                    <div><strong>03 · Connect</strong><p>Read updates and manage your resident record.</p></div>
                </div>
            </section>
            <section aria-label="Portal features" class="bh-landing-grid">
                <article><span class="bh-service-icon" aria-hidden="true">▤</span><h2>Document services</h2><p>Request barangay clearance, residency and indigency certificates.</p></article>
                <article><span class="bh-service-icon" aria-hidden="true">↗</span><h2>Track your requests</h2><p>See status changes and know when your documents are ready for pickup.</p></article>
                <article><span class="bh-service-icon" aria-hidden="true">◎</span><h2>Resident information</h2><p>Manage personal information and stay informed through barangay announcements.</p></article>
            </section>
        </main>
        <footer class="bh-app-footer">BaryoHub · Cebu City · BS Information Technology capstone project</footer>
    </div>
</body>
</html>

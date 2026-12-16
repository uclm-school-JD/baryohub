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
    <body class="bh-app font-sans antialiased">
        <div class="min-h-screen bh-app-surface">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white bh-page-header">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @if(auth()->check() && auth()->user()->hasVerifiedEmail() && auth()->user()->role === \App\Models\User::ROLE_ADMIN && !request()->routeIs('admin.dashboard'))
                    <div class="max-w-7xl mx-auto grid lg:grid-cols-[220px_minmax(0,1fr)] gap-4 p-4">
                        <aside aria-label="Administration" class="bg-white rounded-xl p-4 h-fit space-y-3"><h2 class="font-bold">Administration</h2>
                            @foreach(['admin.dashboard'=>'Dashboard','capstone.admin.index'=>'Residents and officials','admin.staff.index'=>'Staff accounts','office.requests.index'=>'Document queue','admin.barangay-updates.index'=>'Announcements','capstone.admin.audit'=>'Audit log'] as $name=>$label)
                                <a class="block rounded p-2 {{ request()->routeIs($name) ? 'bg-indigo-100 font-bold' : 'hover:bg-gray-100' }}" href="{{ route($name) }}">{{ $label }}</a>
                            @endforeach
                        </aside><div class="min-w-0">{{ $slot }}</div>
                    </div>
                @else
                    {{ $slot }}
                @endif
            </main>
            <footer class="bh-app-footer">BaryoHub · Barangay information and resident services · Cebu City</footer>
        </div>
    </body>
</html>

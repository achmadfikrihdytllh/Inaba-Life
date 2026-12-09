<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | Inaba Life</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Dela+Gothic+One&family=M+PLUS+Rounded+1c:wght@500;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/inaba.css') }}">
</head>
<body class="@yield('theme', 'light')">
    <header class="top">
        <a class="brand" href="{{ route('home') }}">Inaba Life</a>
        <div class="wallet">Level {{ $profile->level }} &middot; {{ $profile->coins }} koin</div>
    </header>

    <nav class="tabs" aria-label="Menu utama">
        @foreach ([
            'home' => 'Beranda', 'quests' => 'Quest', 'battle' => 'Battle', 'friends' => 'Teman',
            'stats' => 'Stats', 'calendar' => 'Kalender', 'personas' => 'Persona', 'shop' => 'Toko', 'midnight' => 'Midnight',
        ] as $route => $label)
            <a href="{{ route($route) }}" @class(['on' => request()->routeIs($route)])>{{ $label }}</a>
        @endforeach
    </nav>

    <main>
        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="flash err" role="alert">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>

    <footer>Fan project tidak resmi. Persona 4 adalah milik ATLUS/SEGA.</footer>
    @stack('scripts')
</body>
</html>

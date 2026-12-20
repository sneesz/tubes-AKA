<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Group Calculator')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">SG</span>
            <span>Student<span class="brand-light">Group</span></span>
        </a>
        <nav>
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="{{ request()->routeIs('calculator*') ? 'active' : '' }}" href="{{ route('calculator') }}">Kalkulator</a>
            <a class="{{ request()->routeIs('history*') ? 'active' : '' }}" href="{{ route('history') }}">Riwayat</a>
        </nav>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <span>Student Group Calculator</span>
        <span>Belajar faktorial dan kombinatorik · O(n)</span>
    </footer>
</body>
</html>

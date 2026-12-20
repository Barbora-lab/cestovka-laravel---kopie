<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Studentská cestovka')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="nav">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="brand"><span class="brand-icon">✈</span> Studentská cestovka</a>

        <nav class="menu">
            <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Přehled</a>
            <a href="{{ route('destinations.index') }}" @class(['active' => request()->routeIs('destinations.*')])>Destinace</a>
            <a href="{{ route('trips.index') }}" @class(['active' => request()->routeIs('trips.*')])>Moje cesty</a>
            <a href="{{ route('budget.index') }}" @class(['active' => request()->routeIs('budget.*')])>Rozpočet</a>
        </nav>

        <div class="auth">
            @auth
                <span>{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="link-btn">Odhlásit se</button>
                </form>
            @else
                <a href="{{ route('login') }}">Přihlásit se</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Registrovat</a>
            @endauth
        </div>
    </div>
</header>

<main class="container">
    @if (session('ok'))
        <div class="alert alert-ok">{{ session('ok') }}</div>
    @endif
    @yield('content')
</main>

<footer>© {{ date('Y') }} Studentská cestovka · Semestrální práce</footer>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>

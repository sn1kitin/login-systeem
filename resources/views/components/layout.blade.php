<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $heading }} - {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="navigatie">
        <nav class="navigatie-binnen">
            <a href="{{ route('home') }}" class="logo">{{ config('app.name') }}</a>

            <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">Home</x-nav-link>

            @auth
                <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link-knop">Uitloggen</button>
                </form>
            @endauth

            @guest
                <x-nav-link href="{{ route('register') }}" :active="request()->routeIs('register')">Registreren</x-nav-link>
                <x-nav-link href="{{ route('login') }}" :active="request()->routeIs('login')">Inloggen</x-nav-link>
            @endguest
        </nav>
    </header>

    <main class="inhoud">
        <h1>{{ $heading }}</h1>

        @if (session('status'))
            <p class="melding" role="status">{{ session('status') }}</p>
        @endif

        {{ $slot }}
    </main>
</body>
</html>

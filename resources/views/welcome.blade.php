<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f9f9f8;
        color: #1b1b18;
        margin: 0;
        padding: 30px;
    }

    header {
        max-width: 900px;
        margin: 0 auto 30px;
        text-align: right;
    }

    a,
    button {
        display: inline-block;
        padding: 8px 18px;
        border: 1px solid #ccc;
        border-radius: 5px;
        text-decoration: none;
        color: #333;
        background: white;
        cursor: pointer;
        font-size: 14px;
    }

    a:hover,
    button:hover {
        background: #eee;
    }

    main {
        max-width: 900px;
        margin: 0 auto;
        padding: 40px;
        background: white;
        border-radius: 10px;
    }
    </style>
    @endif
</head>

<body>
    <header>
        @if (Route::has('login'))
        <nav>
            @auth
            <a href="{{ url('/dashboard') }}">Dashboard</a>

            <form method="POST" action="{{ route('logout') }}" style="display: inline-block;">
                @csrf
                <button type="submit">Logout</button>
            </form>
            @else
            <a href="{{ route('login') }}">Login</a>

            @if (Route::has('register'))
            <a href="{{ route('register') }}">Register</a>
            @endif
            @endauth
        </nav>
        @endif
    </header>

    <main>
        @auth
        <h1>Selamat datang, {{ auth()->user()->name }}!</h1>

        <p>
            Role akun:
            <strong>{{ auth()->user()->role }}</strong>
        </p>

        <p>Kamu berhasil login ke aplikasi Laravel Online Sales.</p>
        @else
        <h1>Laravel Online Sales</h1>

        <p>Selamat datang! Silakan login atau daftar untuk melanjutkan.</p>
        @endauth
    </main>
</body>

</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HappyCook')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            background: #fffaf3;
            color: #392d25;
        }
        a { text-decoration: none; color: inherit; }
        header {
            background: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #0000000d;
        }
        .logo { font-size: 25px; font-weight: bold; color: #f07836; }
        nav { display: flex; gap: 22px; align-items: center; }
        nav a { font-size: 14px; }
        nav a:hover { color: #f07836; }
        .container { width: 86%; max-width: 1200px; margin: 35px auto; }
        .btn {
            display: inline-block;
            background: #f07836;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn:hover { background: #d96120; }
        .btn-secondary { background: #eee2d6; color: #392d25; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
        }
        .card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 3px 15px #0000000b;
        }
        .card img { width: 100%; height: 170px; object-fit: cover; }
        .card-body { padding: 16px; }
        .card h3 { margin-bottom: 8px; }
        .muted { color: #93877d; font-size: 13px; }
        .section-title { margin-bottom: 20px; }
        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin: 7px 0 16px;
            border: 1px solid #e6dcd2;
            border-radius: 8px;
            font: inherit;
        }
        label { font-weight: bold; font-size: 14px; }
        .form-box {
            background: white;
            padding: 25px;
            border-radius: 14px;
            max-width: 750px;
        }
        .alert {
            padding: 13px;
            margin-bottom: 18px;
            border-radius: 8px;
            background: #e7f7e9;
            color: #276b32;
        }
        .error { color: #c0392b; font-size: 13px; }
        footer {
            text-align: center;
            padding: 30px;
            color: #93877d;
            margin-top: 60px;
        }
        @media(max-width: 700px) {
            header { flex-direction: column; gap: 15px; }
            nav { flex-wrap: wrap; justify-content: center; }
            .container { width: 92%; }
        }
    </style>
</head>
<body>

<header>
    <a href="{{ route('home') }}" class="logo">🍳 HappyCook</a>

    <nav>
    <a href="{{ route('home') }}">Beranda</a>
    <a href="{{ route('recipes.index') }}">Resep</a>

    @auth
        <a href="{{ route('recipes.create') }}">Tambah Resep</a>
        <a href="{{ route('favorites.index') }}">Favorit</a>

        <a href="{{ route('profile.show') }}"
           style="font-weight: bold; color: #f07836;">
            {{ Auth::user()->name }}
        </a>

    @else
        @if(Route::has('login'))
            <a href="{{ route('login') }}">Masuk</a>
        @endif

        @if(Route::has('register'))
            <a href="{{ route('register') }}" class="btn">Daftar</a>
        @endif
    @endauth
</nav>
</header>

@if(session('success'))
    <div class="container">
        <div class="alert">{{ session('success') }}</div>
    </div>
@endif

<main>
    @yield('content')
</main>

<footer>
    © {{ date('Y') }} HappyCook — Berbagi Resep, Berbagi Kebahagiaan.
</footer>

</body>
</html>
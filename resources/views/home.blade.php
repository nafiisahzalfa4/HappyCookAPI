@extends('layouts.app')

@section('title', 'HappyCook - Discover, Cook, Share!')

@section('content')

<style>
    .home-page {
        overflow: hidden;
    }

    .hero {
        background: #ffe6cb;
        border-radius: 28px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 30px;
        padding: 45px;
        margin-bottom: 55px;
    }

    .hero-label {
        display: inline-block;
        background: white;
        color: #e87535;
        padding: 9px 16px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .hero h1 {
        font-size: clamp(35px, 5vw, 55px);
        line-height: 1.12;
        color: #493326;
        margin-bottom: 18px;
    }

    .hero h1 span {
        color: #ed7839;
    }

    .hero p {
        line-height: 1.8;
        color: #725d4d;
        margin-bottom: 25px;
    }

    .hero-image {
        width: 100%;
        height: 350px;
        object-fit: cover;
        border-radius: 24px;
        transform: rotate(2deg);
        box-shadow: 10px 12px 0 #f5b875;
    }

    .home-section {
        margin-bottom: 55px;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .section-heading h2 {
        font-size: 27px;
        color: #493326;
    }

    .section-heading a {
        color: #ed7839;
        font-weight: bold;
    }

    .category-card {
        background: white;
        border-radius: 18px;
        padding: 22px 15px;
        text-align: center;
        box-shadow: 0 4px 15px #00000008;
        transition: .2s;
    }

    .category-card:hover,
    .recipe-card:hover {
        transform: translateY(-5px);
    }

    .category-icon {
        font-size: 35px;
        margin-bottom: 12px;
    }

    .category-card h3 {
        font-size: 15px;
    }

    .recipe-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 4px 18px #0000000b;
        transition: .2s;
    }

    .recipe-image {
        width: 100%;
        height: 190px;
        object-fit: cover;
    }

    .recipe-placeholder {
        height: 190px;
        display: grid;
        place-items: center;
        background: #ffeadb;
        font-size: 50px;
    }

    .recipe-info {
        padding: 17px;
    }

    .recipe-info h3 {
        font-size: 17px;
        margin-bottom: 8px;
    }

    .recipe-info p {
        font-size: 13px;
        color: #93877d;
        margin-bottom: 15px;
    }

    .community-banner {
        background: #dff1d8;
        border-radius: 24px;
        padding: 35px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .community-banner h2 {
        margin-bottom: 10px;
        color: #36563b;
    }

    .community-banner p {
        color: #57705a;
        line-height: 1.7;
    }

    .logout-form {
        display: inline-block;
        margin-top: 10px;
    }

    .logout-form button {
        cursor: pointer;
        border: none;
    }

    @media(max-width: 750px) {
        .hero {
            grid-template-columns: 1fr;
            padding: 25px;
        }

        .hero-image {
            height: 240px;
        }

        .section-heading h2 {
            font-size: 21px;
        }

        .community-banner {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="container home-page">

    {{-- HERO --}}
    <section class="hero">
        <div>
            <span class="hero-label">🍊 Welcome to HappyCook!</span>

            @auth
                <h1>
                    Halo, <span>\!</span>
                    Yuk, masak sesuatu!
                </h1>

                <p>
                    Senang melihatmu kembali! Temukan resep baru
                    atau bagikan kreasi masakan terbaikmu.
                </p>

                <a href="{{ route('recipes.create') }}" class="btn">
                    + Bagikan Resep
                </a>

                <a href="{{ route('recipes.index') }}" class="btn btn-secondary">
                    Jelajahi Resep
                </a>

                <form action="{{ route('logout') }}" method="POST"
                      class="logout-form">
                    @csrf
                    <button type="submit" class="btn btn-secondary"
                            onclick="return confirm('Yakin ingin logout?')">
                        Logout
                    </button>
                </form>

            @else
                <h1>
                    Discover.<br>
                    Cook.<br>
                    <span>Share!</span>
                </h1>

                <p>
                    Temukan inspirasi masakan, eksplorasi resep
                    favorit, dan bagikan kreasi lezatmu bersama
                    komunitas HappyCook.
                </p>

                <a href="{{ route('recipes.index') }}" class="btn">
                    Jelajahi Resep
                </a>

                <a href="{{ route('register') }}" class="btn btn-secondary">
                    Gabung Sekarang
                </a>
            @endauth
        </div>

        <div>
            <img
                class="hero-image"
                src="https://images.unsplash.com/photo-1547592180-85f173990554?w=1000"
                alt="Hidangan lezat HappyCook"
            >
        </div>
    </section>

    {{-- CATEGORIES --}}
    <section class="home-section">
        <div class="section-heading">
            <h2>Explore Categories 🥑</h2>
            <a href="{{ route('categories.index') }}">Lihat Semua →</a>
        </div>

        <div class="grid">
            @forelse($categories as $category)
                <div class="category-card">
                    <div class="category-icon">🍽️</div>

                    <h3>{{ $category->name }}</h3>

                    <p class="muted" style="margin-top:7px;">
                        {{ $category->recipes_count }} resep
                    </p>
                </div>
            @empty
                <p>Belum ada kategori. Nantikan kategori favoritmu!</p>
            @endforelse
        </div>
    </section>

    {{-- LATEST RECIPES --}}
    <section class="home-section">
        <div class="section-heading">
            <h2>Fresh from the Kitchen 🍳</h2>
            <a href="{{ route('recipes.index') }}">Lihat Semua →</a>
        </div>

        <div class="grid">
            @forelse($recipes as $recipe)
                <div class="recipe-card">

                    @if($recipe->images->isNotEmpty())
                        <img
                            class="recipe-image"
                            src="{{ asset('storage/'.$recipe->images->first()->image_path) }}"
                            alt="{{ $recipe->title }}"
                        >
                    @else
                        <div class="recipe-placeholder">🍲</div>
                    @endif

                    <div class="recipe-info">
                        <h3>{{ $recipe->title }}</h3>

                        <p>
                            {{ $recipe->category->name ?? 'Tanpa kategori' }}
                            ·
                            <a href="{{ route('users.show', $recipe->user->id) }}"
                            style="color:#ed7839; font-weight:bold;">
                            {{ $recipe->user->name ?? 'Pengguna' }}
                        </a>
                        </p>

                        <a href="{{ route('recipes.show', $recipe) }}"
                           class="btn">
                            Lihat Resep →
                        </a>
                    </div>

                </div>
            @empty
                <div style="background:white;padding:30px;border-radius:15px;grid-column:1/-1;">
                    <h3>Belum ada resep nih! 🍜</h3>

                    <p class="muted" style="margin:10px 0;">
                        Jadilah orang pertama yang membagikan resep di HappyCook.
                    </p>

                    @auth
                        <a href="{{ route('recipes.create') }}" class="btn">
                            Tambahkan Resep
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn">
                            Daftar Sekarang
                        </a>
                    @endauth
                </div>
            @endforelse
        </div>
    </section>

    {{-- COMMUNITY --}}
    <section class="community-banner">
        <div>
            <h2>Good Food, Good Mood! 💚</h2>

            <p>
                Punya resep andalan? Bagikan ke komunitas HappyCook
                dan inspirasi orang lain untuk memasak.
            </p>
        </div>

        @auth
            <a href="{{ route('recipes.create') }}" class="btn">
                Bagikan Resep
            </a>
        @else
            <a href="{{ route('register') }}" class="btn">
                Bergabung
            </a>
        @endauth
    </section>

</div>
@endsection

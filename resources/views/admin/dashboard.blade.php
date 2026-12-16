@extends('layouts.app')

@section('title', 'Dashboard Admin - HappyCook')

@section('content')
<div class="container">

    <div style="margin-bottom:30px;">
        <p style="color:#ed7839;font-weight:bold;">HAPPYCOOK ADMIN PANEL</p>
        <h1 style="margin-top:8px;">Dashboard Admin 👋</h1>
        <p class="muted">Kelola aktivitas dan data HappyCook.</p>
    </div>

    <div class="grid">
        <div class="card" style="padding:25px;background:#ffeadb;">
            <p>Total Pengguna</p>
            <h1 style="font-size:35px;margin-top:10px;">{{ $totalUsers }}</h1>
        </div>

        <div class="card" style="padding:25px;background:#e5f2dc;">
            <p>Total Resep</p>
            <h1 style="font-size:35px;margin-top:10px;">{{ $totalRecipes }}</h1>
        </div>

        <div class="card" style="padding:25px;background:#fff0bc;">
            <p>Total Kategori</p>
            <h1 style="font-size:35px;margin-top:10px;">{{ $totalCategories }}</h1>
        </div>

        <div class="card" style="padding:25px;background:#e8e4ff;">
            <p>Resep Dipublikasikan</p>
            <h1 style="font-size:35px;margin-top:10px;">{{ $publishedRecipes }}</h1>
        </div>
    </div>

    <div style="margin:35px 0;">
        <a href="{{ route('admin.categories.index') }}" class="btn">
            Kelola Kategori
        </a>
    </div>

    <div class="card" style="padding:25px;margin-bottom:25px;">
        <h2>Resep Terbaru 🍳</h2>

        @forelse($latestRecipes as $recipe)
            <div style="padding:15px 0;border-bottom:1px solid #eee;">
                <strong>{{ $recipe->title }}</strong>
                <p class="muted">
                    {{ $recipe->user->name ?? 'Pengguna' }}
                    · {{ ucfirst($recipe->status) }}
                </p>
            </div>
        @empty
            <p style="margin-top:15px;">Belum ada resep.</p>
        @endforelse
    </div>

    <div class="card" style="padding:25px;">
        <h2>Pengguna Terbaru 👥</h2>

        @forelse($latestUsers as $user)
            <div style="padding:15px 0;border-bottom:1px solid #eee;">
                <strong>{{ $user->name }}</strong>
                <p class="muted">{{ $user->email }}</p>
            </div>
        @empty
            <p style="margin-top:15px;">Belum ada pengguna.</p>
        @endforelse
    </div>

</div>
@endsection

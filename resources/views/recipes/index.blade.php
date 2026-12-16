@extends('layouts.app')

@section('title', 'Daftar Resep - HappyCook')

@section('content')
<div class="container">
    <h1 class="section-title">Jelajahi Resep 🍽️</h1>

    <div class="grid">
        @forelse($recipes as $recipe)
            <div class="card">
                @if($recipe->images->isNotEmpty())
                    <img src="{{ asset('storage/'.$recipe->images->first()->image_path) }}" alt="{{ $recipe->title }}">
                @else
                    <div style="height:170px;background:#f4e6d8;display:grid;place-items:center;">🍲</div>
                @endif

                <div class="card-body">
                    <h3>{{ $recipe->title }}</h3>
                    <p class="muted">
                        {{ $recipe->category->name ?? 'Tanpa kategori' }}
                        · {{ $recipe->user->name ?? 'Pengguna' }}
                    </p>
                    <p style="margin:12px 0;">{{ Str::limit($recipe->description, 90) }}</p>
                    <a href="{{ route('recipes.show', $recipe) }}" class="btn">Lihat Detail</a>
                </div>
            </div>
        @empty
            <p>Belum ada resep tersedia.</p>
        @endforelse
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Resep Favorit - HappyCook')

@section('content')
<div class="container">
    <h1 class="section-title">❤️ Resep Favorit Saya</h1>

    <div class="grid">
        @forelse($recipes as $recipe)
            <div class="card">
                <div class="card-body">
                    <h3>{{ $recipe->title }}</h3>
                    <p class="muted">{{ $recipe->category->name ?? 'Tanpa kategori' }}</p>
                    <br>
                    <a href="{{ route('recipes.show', $recipe) }}" class="btn">Lihat Resep</a>
                </div>
            </div>
        @empty
            <p>Belum ada resep favorit.</p>
        @endforelse
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Riwayat - HappyCook')

@section('content')
<div class="container">
    <h1 class="section-title">Riwayat Resep yang Dilihat</h1>

    @forelse($history as $item)
        <div class="card" style="padding:18px;margin-bottom:15px;">
            <h3>{{ $item->recipe->title ?? 'Resep tidak tersedia' }}</h3>

            @if($item->recipe)
                <a href="{{ route('recipes.show', $item->recipe) }}" class="btn">Lihat Resep</a>
            @endif
        </div>
    @empty
        <p>Belum ada riwayat resep.</p>
    @endforelse
</div>
@endsection
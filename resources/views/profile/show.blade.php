@extends('layouts.app')

@section('title', 'Profil Saya - HappyCook')

@section('content')
<div class="container">

    <div class="card" style="padding:30px;margin-bottom:30px;">
        <div style="display:flex;align-items:center;gap:25px;flex-wrap:wrap;">

            @if($user->avatar)
                <img src="{{ asset('storage/'.$user->avatar) }}"
                     style="width:110px;height:110px;border-radius:50%;object-fit:cover;">
            @else
                <div style="width:110px;height:110px;border-radius:50%;background:#ffeadb;display:grid;place-items:center;font-size:40px;">
                    👤
                </div>
            @endif

            <div style="flex:1;">
                <h1>{{ $user->name }}</h1>
                <p style="color:#f07836;">@ {{ $user->username }}</p>
                <p class="muted">{{ $user->email }}</p>
                <p style="margin-top:12px;">
                    {{ $user->bio ?: 'Belum ada bio.' }}
                </p>
            </div>

            <a href="{{ route('profile.edit') }}" class="btn">
                Edit Profil
            </a>
        </div>

        <hr style="margin:25px 0;border:0;border-top:1px solid #eee;">

        <strong>{{ $recipes->count() }} Resep Dibagikan</strong>
    </div>

    <h2 class="section-title">Resep Saya 🍲</h2>

    <div class="grid">
        @forelse($recipes as $recipe)
            <div class="card">
                @if($recipe->images->isNotEmpty())
                    <img src="{{ asset('storage/'.$recipe->images->first()->image_path) }}">
                @else
                    <div style="height:170px;background:#f4e6d8;display:grid;place-items:center;">
                        🍲
                    </div>
                @endif

                <div class="card-body">
                    <h3>{{ $recipe->title }}</h3>
                    <p class="muted">
                        {{ $recipe->category->name ?? 'Tanpa kategori' }}
                    </p>
                    <br>
                    <a href="{{ route('recipes.show', $recipe) }}" class="btn">
                        Lihat Resep
                    </a>
                </div>
            </div>
        @empty
            <p>Kamu belum membagikan resep.</p>
        @endforelse
    </div>

</div>
@endsection

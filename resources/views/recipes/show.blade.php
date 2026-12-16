@extends('layouts.app')

@section('title', $recipe->title.' - HappyCook')

@section('content')
<div class="container">

    <h1 style="margin-bottom:10px;">{{ $recipe->title }}</h1>

    <p class="muted" style="margin-bottom:20px;">
        Oleh {{ $recipe->user->name ?? 'Pengguna' }}
        · {{ $recipe->category->name ?? 'Tanpa kategori' }}
    </p>

    @if($recipe->images->isNotEmpty())
        <img
            src="{{ asset('storage/'.$recipe->images->first()->image_path) }}"
            alt="{{ $recipe->title }}"
            style="width:100%;max-height:420px;object-fit:cover;border-radius:15px;margin-bottom:25px;"
        >
    @endif

    <div class="card" style="padding:25px;margin-bottom:25px;">
        <h2>Tentang Resep</h2>
        <p style="margin-top:12px;line-height:1.8;">{{ $recipe->description }}</p>

        <p style="margin-top:15px;">
            <strong>Waktu:</strong> {{ $recipe->cooking_time }} menit
            &nbsp; | &nbsp;
            <strong>Porsi:</strong> {{ $recipe->servings }}
            &nbsp; | &nbsp;
            <strong>Kesulitan:</strong> {{ ucfirst($recipe->difficulty) }}
        </p>
    </div>

    <div class="card" style="padding:25px;margin-bottom:25px;">
        <h2>Bahan-Bahan</h2>
        <ul style="padding-left:22px;margin-top:15px;line-height:2;">
            @forelse($recipe->ingredients as $ingredient)
                <li>
                    {{ $ingredient->amount }}
                    {{ $ingredient->unit }}
                    {{ $ingredient->ingredient_name }}
                </li>
            @empty
                <li>Belum ada bahan.</li>
            @endforelse
        </ul>
    </div>

    <div class="card" style="padding:25px;margin-bottom:25px;">
        <h2>Langkah Memasak</h2>
        <ol style="padding-left:22px;margin-top:15px;line-height:2;">
            @forelse($recipe->steps as $step)
                <li>{{ $step->instruction }}</li>
            @empty
                <li>Belum ada langkah memasak.</li>
            @endforelse
        </ol>
    </div>

    @auth
        @if(Auth::id() === $recipe->user_id)
            <a href="{{ route('recipes.edit', $recipe) }}" class="btn">Edit Resep</a>

            <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn" style="background:#c0392b;" onclick="return confirm('Hapus resep ini?')">
                    Hapus Resep
                </button>
            </form>
        @endif
    @endauth

</div>
@endsection
@extends('layouts.app')

@section('title', 'Kategori - HappyCook')

@section('content')
<div class="container">
    <h1 class="section-title">Kategori Masakan</h1>

    <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data" class="form-box" style="margin-bottom:30px;">
        @csrf

        <label>Nama Kategori</label>
        <input type="text" name="name" placeholder="Contoh: Makanan Tradisional" required>

        <label>Deskripsi</label>
        <textarea name="description" placeholder="Deskripsi kategori"></textarea>

        <label>Gambar Kategori</label>
        <input type="file" name="image" accept="image/*">

        <button class="btn">Tambah Kategori</button>
    </form>

    <div class="grid">
        @forelse($categories as $category)
            <div class="card">
                <div class="card-body">
                    <h3>{{ $category->name }}</h3>
                    <p>{{ $category->description }}</p>
                    <p class="muted">{{ $category->recipes_count }} resep</p>
                </div>
            </div>
        @empty
            <p>Belum ada kategori.</p>
        @endforelse
    </div>
</div>
@endsection
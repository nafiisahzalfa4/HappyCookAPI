@extends('layouts.app')

@section('title', 'Tambah Kategori - HappyCook')

@section('content')
<div class="container">

    <h1 class="section-title">Tambah Kategori Baru 🍊</h1>

    <form action="{{ route('admin.categories.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="form-box">

        @csrf

        <label>Nama Kategori</label>
        <input type="text" name="name"
               value="{{ old('name') }}"
               placeholder="Contoh: Dessert"
               required>

        <label>Deskripsi</label>
        <textarea name="description" rows="4"
                  placeholder="Deskripsi kategori">{{ old('description') }}</textarea>

        <label>Foto Kategori</label>
        <input type="file" name="image" accept="image/*">

        @foreach($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach

        <button type="submit" class="btn">Simpan Kategori</button>

        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            Batal
        </a>
    </form>

</div>
@endsection

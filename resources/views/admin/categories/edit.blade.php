@extends('layouts.app')

@section('title', 'Edit Kategori - HappyCook')

@section('content')
<div class="container">

    <h1 class="section-title">Edit Kategori ✏️</h1>

    <form action="{{ route('admin.categories.update', $category) }}"
          method="POST"
          enctype="multipart/form-data"
          class="form-box">

        @csrf
        @method('PUT')

        <label>Nama Kategori</label>
        <input type="text" name="name"
               value="{{ old('name', $category->name) }}"
               required>

        <label>Deskripsi</label>
        <textarea name="description" rows="4">{{ old('description', $category->description) }}</textarea>

        <label>Foto Kategori</label>

        @if($category->image)
            <img src="{{ asset('storage/'.$category->image) }}"
                 alt="{{ $category->name }}"
                 style="width:140px;height:110px;object-fit:cover;border-radius:12px;margin:10px 0;">
        @endif

        <input type="file" name="image" accept="image/*">

        @foreach($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach

        <button type="submit" class="btn">Simpan Perubahan</button>

        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            Batal
        </a>
    </form>

</div>
@endsection

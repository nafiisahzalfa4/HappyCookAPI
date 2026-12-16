@extends('layouts.app')

@section('title', 'Tambah Resep - HappyCook')

@section('content')
<div class="container">
    <h1 class="section-title">Bagikan Resep Baru 🍳</h1>

    <form action="{{ route('recipes.store') }}" method="POST" enctype="multipart/form-data" class="form-box">
        @csrf

        <label>Nama Resep</label>
        <input type="text" name="title" value="{{ old('title') }}" required>
        @error('title') <p class="error">{{ $message }}</p> @enderror

        <label>Kategori</label>
        <select name="category_id" required>
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Deskripsi</label>
        <textarea name="description" rows="4" required>{{ old('description') }}</textarea>

        <label>Waktu Memasak (menit)</label>
        <input type="number" name="cooking_time" min="1" value="{{ old('cooking_time') }}" required>

        <label>Jumlah Porsi</label>
        <input type="number" name="servings" min="1" value="{{ old('servings') }}" required>

        <label>Tingkat Kesulitan</label>
        <select name="difficulty" required>
            <option value="easy">Mudah</option>
            <option value="medium">Sedang</option>
            <option value="hard">Sulit</option>
        </select>

        <label>Bahan-Bahan</label>
        <div id="ingredients">
            <div class="ingredient-row">
                <input type="text" name="ingredients[0][ingredient_name]" placeholder="Nama bahan" required>
                <input type="text" name="ingredients[0][amount]" placeholder="Jumlah, contoh: 2" required>
                <input type="text" name="ingredients[0][unit]" placeholder="Satuan, contoh: sdm">
            </div>
        </div>
        <button type="button" class="btn btn-secondary" onclick="addIngredient()">+ Tambah Bahan</button>

        <br><br>

        <label>Langkah Memasak</label>
        <div id="steps">
            <div class="step-row">
                <textarea name="steps[0][instruction]" placeholder="Tuliskan langkah pertama..." required></textarea>
            </div>
        </div>
        <button type="button" class="btn btn-secondary" onclick="addStep()">+ Tambah Langkah</button>

        <br><br>

        <label>Foto Resep</label>
        <input type="file" name="images[]" accept="image/*" multiple>

        <br><br>

        <label>Status Resep</label>
        <select name="status">
            <option value="draft">Simpan sebagai Draft</option>
            <option value="published">Publikasikan</option>
        </select>

        <br><br>
        <button type="submit" class="btn">Simpan Resep</button>
        <a href="{{ route('recipes.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
let ingredientIndex = 1;
let stepIndex = 1;

function addIngredient() {
    document.getElementById('ingredients').insertAdjacentHTML('beforeend', `
        <div class="ingredient-row">
            <input type="text" name="ingredients[${ingredientIndex}][ingredient_name]" placeholder="Nama bahan" required>
            <input type="text" name="ingredients[${ingredientIndex}][amount]" placeholder="Jumlah" required>
            <input type="text" name="ingredients[${ingredientIndex}][unit]" placeholder="Satuan">
        </div>
    `);
    ingredientIndex++;
}

function addStep() {
    document.getElementById('steps').insertAdjacentHTML('beforeend', `
        <div class="step-row">
            <textarea name="steps[${stepIndex}][instruction]" placeholder="Langkah memasak..." required></textarea>
        </div>
    `);
    stepIndex++;
}
</script>
@endsection
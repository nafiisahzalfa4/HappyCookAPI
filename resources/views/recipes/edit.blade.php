@extends('layouts.app')

@section('title', 'Edit Resep - HappyCook')

@section('content')
<div class="container">
    <h1 class="section-title">Edit Resep</h1>

    <form action="{{ route('recipes.update', $recipe) }}" method="POST" enctype="multipart/form-data" class="form-box">
        @csrf
        @method('PUT')

        <label>Nama Resep</label>
        <input type="text" name="title" value="{{ old('title', $recipe->title) }}" required>

        <label>Kategori</label>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $recipe->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Deskripsi</label>
        <textarea name="description" rows="4" required>{{ old('description', $recipe->description) }}</textarea>

        <label>Waktu Memasak (menit)</label>
        <input type="number" name="cooking_time" value="{{ old('cooking_time', $recipe->cooking_time) }}" min="1" required>

        <label>Jumlah Porsi</label>
        <input type="number" name="servings" value="{{ old('servings', $recipe->servings) }}" min="1" required>

        <label>Tingkat Kesulitan</label>
        <select name="difficulty">
            @foreach(['easy' => 'Mudah', 'medium' => 'Sedang', 'hard' => 'Sulit'] as $value => $label)
                <option value="{{ $value }}" {{ old('difficulty', $recipe->difficulty) == $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        <label>Bahan-Bahan</label>
        <div id="ingredients">
            @foreach($recipe->ingredients as $i => $ingredient)
                <div>
                    <input type="text" name="ingredients[{{ $i }}][ingredient_name]" value="{{ $ingredient->ingredient_name }}" placeholder="Nama bahan" required>
                    <input type="text" name="ingredients[{{ $i }}][amount]" value="{{ $ingredient->amount }}" placeholder="Jumlah" required>
                    <input type="text" name="ingredients[{{ $i }}][unit]" value="{{ $ingredient->unit }}" placeholder="Satuan">
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-secondary" onclick="addIngredient()">+ Tambah Bahan</button>

        <br><br>

        <label>Langkah Memasak</label>
        <div id="steps">
            @foreach($recipe->steps as $i => $step)
                <div>
                    <textarea name="steps[{{ $i }}][instruction]" required>{{ $step->instruction }}</textarea>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-secondary" onclick="addStep()">+ Tambah Langkah</button>

        <br><br>

        <label>Tambah Foto Resep</label>
        <input type="file" name="images[]" accept="image/*" multiple>

        <label>Status Resep</label>
        <select name="status">
            <option value="draft" {{ $recipe->status == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ $recipe->status == 'published' ? 'selected' : '' }}>Publikasikan</option>
        </select>

        <br><br>
        <button type="submit" class="btn">Simpan Perubahan</button>
        <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
let ingredientIndex = {{ $recipe->ingredients->count() }};
let stepIndex = {{ $recipe->steps->count() }};

function addIngredient() {
    document.getElementById('ingredients').insertAdjacentHTML('beforeend', `
        <div>
            <input type="text" name="ingredients[${ingredientIndex}][ingredient_name]" placeholder="Nama bahan" required>
            <input type="text" name="ingredients[${ingredientIndex}][amount]" placeholder="Jumlah" required>
            <input type="text" name="ingredients[${ingredientIndex}][unit]" placeholder="Satuan">
        </div>
    `);
    ingredientIndex++;
}

function addStep() {
    document.getElementById('steps').insertAdjacentHTML('beforeend', `
        <div>
            <textarea name="steps[${stepIndex}][instruction]" placeholder="Langkah memasak..." required></textarea>
        </div>
    `);
    stepIndex++;
}
</script>
@endsection
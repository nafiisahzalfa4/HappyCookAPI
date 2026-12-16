<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\RecipeIngredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecipeIngredientController extends Controller
{
    public function store(Request $request, Recipe $recipe)
    {
        abort_unless($recipe->user_id === Auth::id(), 403);

        $data = $request->validate([
            'ingredient_name' => 'required|string|max:150',
            'amount' => 'required|string|max:100',
            'unit' => 'nullable|string|max:50',
        ]);

        $recipe->ingredients()->create($data);

        return back()->with('success', 'Bahan berhasil ditambahkan.');
    }

    public function update(Request $request, RecipeIngredient $ingredient)
    {
        abort_unless($ingredient->recipe->user_id === Auth::id(), 403);

        $data = $request->validate([
            'ingredient_name' => 'required|string|max:150',
            'amount' => 'required|string|max:100',
            'unit' => 'nullable|string|max:50',
        ]);

        $ingredient->update($data);

        return back()->with('success', 'Bahan berhasil diperbarui.');
    }

    public function destroy(RecipeIngredient $ingredient)
    {
        abort_unless($ingredient->recipe->user_id === Auth::id(), 403);

        $ingredient->delete();

        return back()->with('success', 'Bahan berhasil dihapus.');
    }
}

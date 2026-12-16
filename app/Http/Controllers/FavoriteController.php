<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $recipes = Recipe::with(['category', 'images', 'user'])
            ->whereHas('favorites', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest()
            ->paginate(12);

        return view('favorites.index', compact('recipes'));
    }

    public function store(Recipe $recipe)
    {
        Favorite::firstOrCreate([
            'user_id' => Auth::id(),
            'recipe_id' => $recipe->id,
        ]);

        return back()->with('success', 'Resep ditambahkan ke favorit.');
    }

    public function destroy(Recipe $recipe)
    {
        Favorite::where('user_id', Auth::id())
            ->where('recipe_id', $recipe->id)
            ->delete();

        return back()->with('success', 'Resep dihapus dari favorit.');
    }
}

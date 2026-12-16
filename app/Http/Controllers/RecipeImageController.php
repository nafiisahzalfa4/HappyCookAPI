<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\RecipeImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RecipeImageController extends Controller
{
    public function store(Request $request, Recipe $recipe)
    {
        abort_unless($recipe->user_id === Auth::id(), 403);

        $request->validate([
            'images' => 'required|array',
            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        foreach ($request->file('images') as $image) {
            $path = $image->store('recipes', 'public');

            $recipe->images()->create([
                'image_path' => $path,
                'is_primary' => !$recipe->images()->exists(),
            ]);
        }

        return back()->with('success', 'Foto resep berhasil ditambahkan.');
    }

    public function destroy(RecipeImage $image)
    {
        abort_unless($image->recipe->user_id === Auth::id(), 403);

        Storage::disk('public')->delete($image->image_path);

        $wasPrimary = $image->is_primary;
        $recipe = $image->recipe;

        $image->delete();

        if ($wasPrimary) {
            $nextImage = $recipe->images()->first();

            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}

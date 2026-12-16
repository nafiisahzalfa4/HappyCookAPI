<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\RecipeStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RecipeStepController extends Controller
{
    public function store(Request $request, Recipe $recipe)
    {
        abort_unless($recipe->user_id === Auth::id(), 403);

        $data = $request->validate([
            'instruction' => 'required|string',
            'image' => 'nullable|image|max:5120',
        ]);

        $data['step_number'] = ($recipe->steps()->max('step_number') ?? 0) + 1;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('recipe-steps', 'public');
        }

        $recipe->steps()->create($data);

        return back()->with('success', 'Langkah berhasil ditambahkan.');
    }

    public function update(Request $request, RecipeStep $step)
    {
        abort_unless($step->recipe->user_id === Auth::id(), 403);

        $data = $request->validate([
            'instruction' => 'required|string',
            'image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            if ($step->image) {
                Storage::disk('public')->delete($step->image);
            }

            $data['image'] = $request->file('image')->store('recipe-steps', 'public');
        }

        $step->update($data);

        return back()->with('success', 'Langkah berhasil diperbarui.');
    }

    public function destroy(RecipeStep $step)
    {
        abort_unless($step->recipe->user_id === Auth::id(), 403);

        if ($step->image) {
            Storage::disk('public')->delete($step->image);
        }

        $step->delete();

        return back()->with('success', 'Langkah berhasil dihapus.');
    }
}

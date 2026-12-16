<?php

namespace App\Http\Controllers;

use App\Models\RecipeView;
use Illuminate\Support\Facades\Auth;

class RecipeViewController extends Controller
{
    public function index()
    {
        $history = RecipeView::with([
            'recipe.user',
            'recipe.category',
            'recipe.images'
        ])
            ->where('user_id', Auth::id())
            ->latest('viewed_at')
            ->paginate(15);

        return view('history.index', compact('history'));
    }

    public function destroy(RecipeView $view)
    {
        abort_unless($view->user_id === Auth::id(), 403);

        $view->delete();

        return back()->with('success', 'Riwayat berhasil dihapus.');
    }

    public function clear()
    {
        RecipeView::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Semua riwayat berhasil dihapus.');
    }
}

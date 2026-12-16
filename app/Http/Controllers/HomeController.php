<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('recipes')
            ->orderBy('name')
            ->get();

        $recipes = Recipe::with([
                'user',
                'category',
                'images'
            ])
            ->where('status', 'published')
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact(
            'categories',
            'recipes'
        ));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Recipe;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalRecipes = Recipe::count();
        $totalCategories = Category::count();

        $publishedRecipes = Recipe::where('status', 'published')->count();
        $draftRecipes = Recipe::where('status', 'draft')->count();

        $latestUsers = User::latest()->take(5)->get();
        $latestRecipes = Recipe::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalRecipes',
            'totalCategories',
            'publishedRecipes',
            'draftRecipes',
            'latestUsers',
            'latestRecipes'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::with(['user', 'category', 'images'])
            ->where('status', 'published')
            ->latest()
            ->paginate(12);

        return view('recipes.index', compact('recipes'));
    }   

    public function show(Recipe $recipe)
    {
        abort_unless(
            $recipe->status === 'published' ||
            (Auth::check() && $recipe->user_id === Auth::id()),
            404
        );

        $recipe->load([
            'user', 'category', 'images',
            'ingredients', 'steps'
        ]);

        if (Auth::check()) {
            $recipe->views()->create([
                'user_id' => Auth::id(),
                'viewed_at' => now(),
            ]);
        }

        return view('recipes.show', compact('recipe'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('recipes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'cooking_time' => 'required|integer|min:1',
            'servings' => 'required|integer|min:1',
            'difficulty' => 'required|in:easy,medium,hard',
            'status' => 'required|in:draft,published',
            'ingredients' => 'required|array|min:1',
            'ingredients.*.ingredient_name' => 'required|string|max:150',
            'ingredients.*.amount' => 'required|string|max:100',
            'ingredients.*.unit' => 'nullable|string|max:50',
            'steps' => 'required|array|min:1',
            'steps.*.instruction' => 'required|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $recipe = DB::transaction(function () use ($request, $data) {
            $slug = $this->makeSlug($data['title']);

            $recipe = Recipe::create([
                'user_id' => Auth::id(),
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'slug' => $slug,
                'description' => $data['description'],
                'cooking_time' => $data['cooking_time'],
                'servings' => $data['servings'],
                'difficulty' => $data['difficulty'],
                'status' => $data['status'],
            ]);

            foreach ($data['ingredients'] as $ingredient) {
                $recipe->ingredients()->create($ingredient);
            }

            foreach ($data['steps'] as $index => $step) {
                $recipe->steps()->create([
                    'step_number' => $index + 1,
                    'instruction' => $step['instruction'],
                ]);
            }

            foreach ($request->file('images', []) ?? [] as $index => $image) {
                $path = $image->store('recipes', 'public');

                $recipe->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                ]);
            }

            return $recipe;
        });

        return redirect()->route('recipes.show', $recipe)
            ->with('success', 'Resep berhasil ditambahkan.');
    }

    public function edit(Recipe $recipe)
    {
        $this->authorizeOwner($recipe);

        $categories = Category::orderBy('name')->get();
        $recipe->load(['ingredients', 'steps', 'images']);

        return view('recipes.edit', compact('recipe', 'categories'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $this->authorizeOwner($recipe);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'cooking_time' => 'required|integer|min:1',
            'servings' => 'required|integer|min:1',
            'difficulty' => 'required|in:easy,medium,hard',
            'status' => 'required|in:draft,published',
            'ingredients' => 'required|array|min:1',
            'ingredients.*.ingredient_name' => 'required|string|max:150',
            'ingredients.*.amount' => 'required|string|max:100',
            'ingredients.*.unit' => 'nullable|string|max:50',
            'steps' => 'required|array|min:1',
            'steps.*.instruction' => 'required|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        DB::transaction(function () use ($request, $data, $recipe) {
            $recipe->update([
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'slug' => $this->makeSlug($data['title'], $recipe->id),
                'description' => $data['description'],
                'cooking_time' => $data['cooking_time'],
                'servings' => $data['servings'],
                'difficulty' => $data['difficulty'],
                'status' => $data['status'],
            ]);

            $recipe->ingredients()->delete();
            foreach ($data['ingredients'] as $ingredient) {
                $recipe->ingredients()->create($ingredient);
            }

            $recipe->steps()->delete();
            foreach ($data['steps'] as $index => $step) {
                $recipe->steps()->create([
                    'step_number' => $index + 1,
                    'instruction' => $step['instruction'],
                ]);
            }

            foreach ($request->file('images', []) ?? [] as $image) {
                $path = $image->store('recipes', 'public');

                $recipe->images()->create([
                    'image_path' => $path,
                    'is_primary' => !$recipe->images()->exists(),
                ]);
            }
        });

        return redirect()->route('recipes.show', $recipe)
            ->with('success', 'Resep berhasil diperbarui.');
    }

    public function destroy(Recipe $recipe)
    {
        $this->authorizeOwner($recipe);

        foreach ($recipe->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        foreach ($recipe->steps as $step) {
            if ($step->image) {
                Storage::disk('public')->delete($step->image);
            }
        }

        $recipe->delete();

        return redirect()->route('recipes.index')
            ->with('success', 'Resep berhasil dihapus.');
    }

    private function makeSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        while (
            Recipe::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function authorizeOwner(Recipe $recipe): void
    {
        abort_unless(
            Auth::check() && $recipe->user_id === Auth::id(),
            403
        );
    }
}

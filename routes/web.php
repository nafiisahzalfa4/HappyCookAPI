<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RecipeImageController;
use App\Http\Controllers\RecipeIngredientController;
use App\Http\Controllers\RecipeStepController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\RecipeReviewController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentLikeController;
use App\Http\Controllers\RecipeViewController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;


// ==========================================
// BERANDA
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ==========================================
// AUTHENTICATION
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// KATEGORI PUBLIK
// ==========================================

Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');


// ==========================================
// PROFIL PENGGUNA PUBLIK
// ==========================================

Route::get('/users/{user}', [ProfileController::class, 'showUser'])
    ->name('users.show');


// ==========================================
// RESEP PUBLIK
// ==========================================

Route::get('/recipes', [RecipeController::class, 'index'])
    ->name('recipes.index');


// ==========================================
// FITUR PENGGUNA LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');


    // RESEP
    Route::get('/recipes/create', [RecipeController::class, 'create'])
        ->name('recipes.create');

    Route::post('/recipes', [RecipeController::class, 'store'])
        ->name('recipes.store');

    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])
        ->name('recipes.edit');

    Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])
        ->name('recipes.update');

    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])
        ->name('recipes.destroy');


    // FOTO RESEP
    Route::post('/recipes/{recipe}/images', [RecipeImageController::class, 'store'])
        ->name('recipes.images.store');

    Route::delete('/recipe-images/{image}', [RecipeImageController::class, 'destroy'])
        ->name('recipes.images.destroy');


    // BAHAN RESEP
    Route::post('/recipes/{recipe}/ingredients', [RecipeIngredientController::class, 'store'])
        ->name('recipes.ingredients.store');

    Route::put('/ingredients/{ingredient}', [RecipeIngredientController::class, 'update'])
        ->name('ingredients.update');

    Route::delete('/ingredients/{ingredient}', [RecipeIngredientController::class, 'destroy'])
        ->name('ingredients.destroy');


    // LANGKAH MEMASAK
    Route::post('/recipes/{recipe}/steps', [RecipeStepController::class, 'store'])
        ->name('recipes.steps.store');

    Route::put('/steps/{step}', [RecipeStepController::class, 'update'])
        ->name('steps.update');

    Route::delete('/steps/{step}', [RecipeStepController::class, 'destroy'])
        ->name('steps.destroy');


    // FAVORIT
    Route::get('/favorites', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    Route::post('/favorites/{recipe}', [FavoriteController::class, 'store'])
        ->name('favorites.store');

    Route::delete('/favorites/{recipe}', [FavoriteController::class, 'destroy'])
        ->name('favorites.destroy');


    // ULASAN
    Route::post('/recipes/{recipe}/reviews', [RecipeReviewController::class, 'store'])
        ->name('reviews.store');

    Route::delete('/reviews/{review}', [RecipeReviewController::class, 'destroy'])
        ->name('reviews.destroy');


    // KOMENTAR
    Route::post('/recipes/{recipe}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    Route::put('/comments/{comment}', [CommentController::class, 'update'])
        ->name('comments.update');

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');


    // LIKE KOMENTAR
    Route::post('/comments/{comment}/like', [CommentLikeController::class, 'toggle'])
        ->name('comments.like');


    // RIWAYAT
    Route::get('/history', [RecipeViewController::class, 'index'])
        ->name('history.index');

    Route::delete('/history/{view}', [RecipeViewController::class, 'destroy'])
        ->name('history.destroy');

    Route::delete('/history', [RecipeViewController::class, 'clear'])
        ->name('history.clear');


    // FOLLOW
    Route::get('/follows', [FollowController::class, 'index'])
        ->name('follows.index');

    Route::post('/follow/{user}', [FollowController::class, 'toggle'])
        ->name('follow.toggle');


    // NOTIFIKASI
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::put('/notifications/{notification}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');

    Route::put('/notifications/read-all', [NotificationController::class, 'readAll'])
        ->name('notifications.readAll');

    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])
        ->name('notifications.destroy');

});


// ==========================================
// DETAIL RESEP
// HARUS SETELAH ROUTE RECIPES/CREATE
// ==========================================

Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])
    ->name('recipes.show');


// ==========================================
// ADMIN
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('/categories', AdminCategoryController::class)
            ->except(['show']);

    });

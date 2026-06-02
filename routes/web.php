<?php

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\PublicArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article:slug}', function (App\Models\Article $article) {
    return redirect()->route('articles.show', $article);
});
Route::get('/berita/{article:slug}', [App\Http\Controllers\PublicArticleController::class, 'show'])->name('articles.show');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route Group Middleware Auth untuk bagian backend Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'users' => \App\Models\User::count(),
            'categories' => Category::count(),
            'articles' => Article::count(),
        ]);
    })->name('dashboard');

    Route::resource('users', App\Http\Controllers\Admin\UserController::class)->except(['show']);
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class)->except(['show']);
    Route::resource('articles', App\Http\Controllers\Admin\ArticleController::class)->except(['show']);
    Route::resource('tags', App\Http\Controllers\TagController::class)->except(['show']);
});

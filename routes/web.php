<?php

use App\Http\Controllers\ArticlesController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. GUEST (Bisa diakses siapa saja)
// ==========================================
Route::get('/', [ArticlesController::class, 'index'])->name('home');
Route::get('/article/{id}', [ArticlesController::class, 'show'])->name('articles.show');

// Route untuk Login/Register (Manual)
Route::get('/login', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'loginStore']);
Route::get('/register', [AuthController::class, 'registerView'])->name('register');
Route::post('/register', [AuthController::class, 'registerStore']);

Route::get('/category/{id}', [ArticlesController::class, 'category']);
// ==========================================
// 2. AUTH (Harus Login Dulu)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/articles/create', [ArticlesController::class, 'create'])->name('articles.create');
    Route::post('/articles/store', [ArticlesController::class, 'store'])->name('articles.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ==========================================
    // 3. ADMIN (Hanya Role Admin)
    // ==========================================
    Route::middleware('can:admin-access')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/articles', [AdminController::class, 'manageArticles'])->name('admin.articles');
        Route::get('/articles/{id}/edit', [ArticlesController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{id}', [ArticlesController::class, 'update'])->name('articles.update');
        Route::delete('/articles/{id}', [ArticlesController::class, 'destroy'])->name('articles.destroy');
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        // Tambahkan route CRUD artikel di sini nanti
    });

});

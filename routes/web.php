<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'front'])->name('posts');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/posts', [PostController::class, 'index'])->name('posts-index');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts-create');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts-edit');
    Route::post('/posts', [PostController::class, 'store'])->name('posts-store');
    Route::patch('/posts/{post}', [PostController::class, 'update'])->name('posts-update');
    Route::delete('/posts/{post}', [PostController::class, 'delete'])->name('posts-delte');

    Route::post('/upload-image', [PostController::class, 'upload'])->name('upload-image');
    Route::post('/upload-image/remove', [PostController::class, 'remove'])->name('remove-image');
});

<?php

use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\PostViewController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('posts', PostController::class);
    Route::resource('tags', TagController::class);
});

Route::get('/', [FeedController::class, 'index'])->name('feed');
Route::get('/posts/{post}', [PostViewController::class, 'show'])->name('posts.show');

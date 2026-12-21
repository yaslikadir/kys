<?php

use App\Http\Controllers\Backend\PostCategoryController as BackendPostCategoryController;
use App\Http\Controllers\Backend\PostController as BackendPostController;
use App\Http\Controllers\Frontend\BlogController;
use Illuminate\Support\Facades\Route;

// Yönetim rotaları web.php'deki mevcut auth + verified admin korumasını kullanır.
Route::prefix('admin')->middleware(['auth', 'verified'])->group(function () {
    Route::post('posts/media', [BackendPostController::class, 'uploadInlineImage'])->name('posts.media.upload');
    Route::resource('posts', BackendPostController::class)->except(['show']);
    Route::resource('post-categories', BackendPostCategoryController::class)->except(['show']);
});

// Public rotalar. Bu dosyayı genel /{slug} sayfa rotasından önce yükleyin.
Route::prefix('yazilar')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/kategori/{category:slug}', [BlogController::class, 'category'])->name('category');
    Route::get('/{post:slug}', [BlogController::class, 'show'])->name('show');
});

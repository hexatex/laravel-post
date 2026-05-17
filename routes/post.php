<?php

use Illuminate\Support\Facades\Route;
use Hexatex\LaravelPost\Http\Controllers\Admin;
use Hexatex\LaravelPost\Http\Controllers\Web;

Route::bindPostModel();

// Admin Routes
Route::middleware('can:admin-features.access')->group(function () {

    // Api
    Route::prefix('admin/api')->middleware('api')->group(function () {
        Route::post('post/index', [Admin\Api\PostController::class, 'index'])->middleware('can:post.index')->name('admin.post.index');
        Route::get('post/{post}', [Admin\Api\PostController::class, 'get'])->middleware('can:view,post')->name('admin.post.get');
        Route::post('post', [Admin\Api\PostController::class, 'store'])->middleware('can:post.store')->name('admin.post.store');
        Route::put('post/{post}', [Admin\Api\PostController::class, 'update'])->middleware('can:update,post')->name('admin.post.update');
        Route::delete('post/{post}', [Admin\Api\PostController::class, 'destroy'])->middleware('can:destroy,post')->name('admin.post.destroy');
    });

    // Web
    Route::prefix('admin')->middleware('web')->group(function () {
        Route::get('post', [Admin\PostController::class, 'index'])->middleware('can:post.index')->name('admin.web.post.index');
        Route::get('post/{post}', [Admin\PostController::class, 'show'])->middleware('can:view,post')->name('admin.web.post.show');
    });
});

// Public Api Routes
Route::prefix('api')->middleware('api')->group(function () {
    Route::post('post/index', [Web\Api\PostController::class, 'index'])->middleware('can:post.index')->name('web.post.index');
    Route::get('post/{post}', [Web\Api\PostController::class, 'get'])->middleware('can:view,post')->name('web.post.get');
});

// Public Web Routes
Route::middleware('web')->group(function () {
    Route::get('post', [Web\PostController::class, 'index'])->middleware('can:post.index')->name('post.index');
    Route::get('post/{post}', [Web\PostController::class, 'show'])->middleware('can:view,post')->name('post.show');
});

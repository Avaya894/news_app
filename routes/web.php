<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('/user')->group(function(){
    Route::get('/', [UserController::class, 'index'])->name('user.index');
    Route::post('/store', [UserController::class, 'store'])->name('user.store');
});

Route::prefix('/news')->group(function(){
    Route::get('/', [NewsController::class, 'index'])->name('news.index');
    Route::get('/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/store', [NewsController::class, 'store'])->name('news.store');
    Route::get('/edit/{newsuuid}', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/update/{newsuuid}', [NewsController::class, 'updateSave'])->name('news.update.save');
});

Route::prefix('/comment')->group(function(){
    // Route::get('/', [UserController::class, 'index'])->name('user.index');
    Route::post('/store', [CommentController::class, 'store'])->name('comment.store');
});

<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('/auth')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user.index');
    Route::post('/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post("/register", [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout')->middleware('auth');
});

Route::resource('news', NewsController::class)->middleware('auth');

Route::patch('/news/{news}/status', [NewsController::class, 'updatePublishstatus'])
->name('news.updatePublishstatus')
->middleware('auth');

Route::resource('category', categoryController::class)->middleware('auth');

Route::resource('comment', CommentController::class)->middleware('auth');

// Route::prefix('/comment')->group(function () {
//     Route::get('/', [CommentController::class, 'index'])->name('comment.index');
//     Route::post('/store', [CommentController::class, 'store'])->name('comment.store');
//     Route::get('/show/{comment_id}', [CommentController::class, 'show'])->name('comment.show');
//     Route::get('/edit/{comment_id}', [CommentController::class, 'edit'])->name('comment.edit');
//     Route::put('/update}', [CommentController::class, 'update'])->name('comment.update');
//     Route::delete('/delete}', [CommentController::class, 'destroy'])->name('comment.destroy');
// });
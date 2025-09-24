<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CategoryController;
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

// Route::prefix('/news')->group(function () {
//     Route::get('/', [NewsController::class, 'index'])->name('news.index');
//     Route::get('/show/{newsuuid}', [NewsController::class, 'show'])->name('news.show');
//     Route::get('/create', [NewsController::class, 'create'])->name('news.create');
//     Route::post('/store', [NewsController::class, 'store'])->name('news.store');
//     Route::get('/edit/{newsuuid}', [NewsController::class, 'edit'])->name('news.edit');
//     Route::put('/update/{newsuuid}', [NewsController::class, 'update'])->name('news.update.save');
//     Route::delete('/delete}', [NewsController::class, 'destroy'])->name('news.destroy');
// })->middleware('auth');

Route::resource('news', NewsController::class)->middleware('auth');
Route::resource('category', CategoryController::class)->middleware('auth');

Route::prefix('/comment')->group(function () {
    Route::get('/', [CommentController::class, 'index'])->name('comment.index');
    Route::post('/store', [CommentController::class, 'store'])->name('comment.store');
    Route::get('/show/{commentuuid}', [CommentController::class, 'show'])->name('comment.show');
    Route::get('/edit/{commentuuid}', [CommentController::class, 'edit'])->name('comment.edit');
    Route::put('/update}', [CommentController::class, 'update'])->name('comment.update');
    Route::delete('/delete}', [CommentController::class, 'destroy'])->name('comment.destroy');
});

// Route::prefix('/category')->group(function () {
//     Route::get('/', [CategoryController::class, 'index'])->name('category.index');
//     Route::get('/show/{categoryuuid}', [CategoryController::class, 'show'])->name('category.show');
//     Route::get('/create', [CategoryController::class, 'create'])->name('category.create');
//     Route::post('/store', [CategoryController::class, 'store'])->name('category.store');
//     Route::get('/edit/{categoryuuid}', [CategoryController::class, 'edit'])->name('category.edit');
//     Route::post('/update/{categoryuuid}', [CategoryController::class, 'update'])->name('category.update');
//     Route::delete('/delete', [CategoryController::class, 'destroy'])->name('category.destroy');
// })->middleware('auth');

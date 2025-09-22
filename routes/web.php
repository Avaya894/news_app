<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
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

Route::prefix('/news')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('news.index');
    Route::get('/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/store', [NewsController::class, 'store'])->name('news.store');
    Route::get('/edit/{newsuuid}', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/update/{newsuuid}', [NewsController::class, 'update'])->name('news.update.save');
})->middleware('auth');

Route::prefix('/comment')->group(function () {
    // Route::get('/', [UserController::class, 'index'])->name('user.index');
    Route::post('/store', [CommentController::class, 'store'])->name('comment.store');
});

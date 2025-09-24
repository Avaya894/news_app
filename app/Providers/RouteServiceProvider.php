<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        parent::boot();

        // Bind `news` parameter to UUID instead of id
        \Illuminate\Support\Facades\Route::bind('news', function ($value) {
            return \App\Models\News::where('NewsUUID', $value)->firstOrFail();
        });

         // Bind `category` parameter to UUID instead of id
        \Illuminate\Support\Facades\Route::bind('categories', function ($value) {
            return \App\Models\Category::where('CategoryUUID', $value)->firstOrFail();
        });

        // Bind `comment` parameter to UUID instead of id
        \Illuminate\Support\Facades\Route::bind('comments', function ($value) {
            return \App\Models\Comment::where('CommentUUID', $value)->firstOrFail();
        });
    }
}
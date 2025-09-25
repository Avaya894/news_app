<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Adds category::deleted_at col for soft-delete operation
        Schema::table('categories', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Adds Comment::deleted_at col for soft-delete operation
        Schema::table('comments', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Adds News::deleted_at col for soft-delete operation
        Schema::table('news', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Adds Comment::deleted_at col for soft-delete operation
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove category::deleted_at col for soft-delete operation
        Schema::table('categories', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove category::deleted_at col for soft-delete operation
        Schema::table('comments', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove category::deleted_at col for soft-delete operation
        Schema::table('news', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove category::deleted_at col for soft-delete operation
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};

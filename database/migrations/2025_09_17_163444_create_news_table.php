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
        Schema::create('news', function (Blueprint $table) {
            $table->uuid('news_id')->primary();
            $table->string('title');
            $table->text('description');
            $table->enum('status', ['On', 'Off'])->default('On');
            $table->enum('publish', ['Published', 'Unpublished'])->default('Unpublished')->nullable();
            $table->uuid('insert_by')->nullable();
            $table->uuid('modified_by')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('modified_at')->useCurrent();

            $table->foreignUuid('user_id')->references('user_id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};

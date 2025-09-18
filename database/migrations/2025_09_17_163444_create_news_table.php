<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->uuid('NewsUUID')->primary();
            $table->string('Title');
            $table->string('Description');
            $table->enum('Status', ['A', 'I', 'X']);
            $table->uuid('InsertPersonUUID')->nullable();
            $table->uuid('ModifyPersonUUID')->nullable();
            $table->timestamp('InsertDate')->useCurrent();
            $table->timestamp('ModifyDate')->useCurrent();

            $table->foreignUuid('UserUUID')->references('UserUUID')->on('users');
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

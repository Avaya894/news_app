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
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('UserUUID')->primary();
            $table->string('UserName');
            $table->string('Password');
            $table->enum('Status', ['On', 'Off'])->default('On');
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->uuid('InsertPersonUUID')->nullable();
            $table->uuid('ModifyPersonUUID')->nullable();
            $table->timestamp('InsertDate')->useCurrent();
            $table->timestamp('ModifyDate')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

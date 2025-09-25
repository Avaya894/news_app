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
        // Creates table 'categories'
        Schema::create('categories', function (Blueprint $table) {
            $table->uuid('category_id')->primary();
            $table->string('category');
            $table->string('tags')->nullable();
            $table->enum('status', ['On', 'Off'])->default('On');
            $table->uuid('insert_by')->nullable();
            $table->uuid('modified_by')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('modified_at')->useCurrent();
        });

        // Creates new column User::(category_id) and foreignKey to category::category_id
        Schema::table('news', function (Blueprint $table) {
            $table->foreignUuid('category_id')
                ->nullable() // column can be null
                ->constrained('categories', 'category_id') // foreign key to categories.category_id
                ->nullOnDelete();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drops new column User::(category_id) and foreignKey to category::category_id
        Schema::table('news', function (Blueprint $table) {
            // Drop foreign key first, then column
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });

        // Drops table 'categories'
        Schema::dropIfExists('categories');
    }
};

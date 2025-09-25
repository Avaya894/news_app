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
            $table->uuid('CategoryUUID')->primary();
            $table->string('Category');
            $table->string('Tags')->nullable();
            $table->enum('status', ['On', 'Off'])->default('On');
            $table->uuid('insert_by')->nullable();
            $table->uuid('modified_by')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('modified_at')->useCurrent();
        });

        // Creates new column User::(CategoryUUID) and foreignKey to Category::CategoryUUID
        Schema::table('news', function (Blueprint $table) {
            $table->foreignUuid('CategoryUUID')
                ->nullable() // column can be null
                ->constrained('categories', 'CategoryUUID') // foreign key to categories.CategoryUUID
                ->nullOnDelete();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drops new column User::(CategoryUUID) and foreignKey to Category::CategoryUUID
        Schema::table('news', function (Blueprint $table) {
            // Drop foreign key first, then column
            $table->dropForeign(['CategoryUUID']);
            $table->dropColumn('CategoryUUID');
        });

        // Drops table 'categories'
        Schema::dropIfExists('categories');
    }
};

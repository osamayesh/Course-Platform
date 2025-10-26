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
        Schema::table('courses', function (Blueprint $table) {
            // Drop unnecessary fields for simplified course model
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'instructor_name',
                'user_id',
                'price',
                'duration_hours',
                'level',
                'status',
                'category',
                'published_at'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Add back the dropped fields
            $table->string('instructor_name');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('price', 8, 2)->default(0.00);
            $table->integer('duration_hours')->default(0);
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->default('beginner');
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->string('category')->nullable();
            $table->timestamp('published_at')->nullable();
        });
    }
};

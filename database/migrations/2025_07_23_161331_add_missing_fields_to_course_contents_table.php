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
        Schema::table('course_contents', function (Blueprint $table) {
            // Add missing fields
            $table->text('about_the_course')->nullable()->after('course_id');
            $table->string('course_logo')->nullable()->after('about_the_course');
            $table->text('course_content')->nullable()->after('objectives');
            $table->text('projects')->nullable()->after('course_content');
            $table->text('highlight')->nullable()->after('projects');
            
            // Modify tools and platforms to store JSON data with icon URLs
            $table->json('tools')->nullable()->change();
            $table->json('platforms')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_contents', function (Blueprint $table) {
            // Remove the added fields
            $table->dropColumn([
                'about_the_course',
                'course_logo', 
                'course_content',
                'projects'
            ]);
            
            // Change tools and platforms back to text
            $table->text('tools')->nullable()->change();
            $table->text('platforms')->nullable()->change();
        });
    }
};

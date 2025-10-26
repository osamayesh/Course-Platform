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
        Schema::create('course_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade'); // Link to courses table
            $table->string('section_title'); // e.g., "Introduction", "Module 1", etc.
            $table->text('content'); // The actual content/lesson material
            $table->text('objectives'); // Learning objectives for this section
            $table->text('models')->nullable(); // Models, frameworks, or concepts taught
            $table->string('content_type')->default('lesson'); // lesson, quiz, assignment, video, etc.
            $table->string('video_url')->nullable(); // If content includes video
            $table->json('resources')->nullable(); // Additional resources, files, links
            $table->integer('order')->default(0); // Order of content within the course
            $table->integer('duration_minutes')->default(0); // Duration for this content section
            $table->boolean('is_free')->default(false); // Whether this content is free preview
            $table->timestamps();
            
            // Index for better performance on course queries
            $table->index(['course_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_contents');
    }
}; 
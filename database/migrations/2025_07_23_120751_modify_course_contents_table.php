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
            // Drop unnecessary fields
            $table->dropColumn([
                'section_title',
                'content',
                'models',
                'content_type',
                'video_url',
                'resources',
                'order',
                'duration_minutes',
                'is_free'
            ]);
            
            // Add new fields for course content
            $table->text('angular_project')->nullable()->after('objectives');
            $table->text('tools')->nullable()->after('angular_project');
            $table->text('platforms')->nullable()->after('tools');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_contents', function (Blueprint $table) {
            // Remove the new fields
            $table->dropColumn([
                'angular_project',
                'tools',
                'platforms'
            ]);
            
            // Add back the old fields
            $table->string('section_title');
            $table->text('content');
            $table->text('models')->nullable();
            $table->string('content_type')->default('lesson');
            $table->string('video_url')->nullable();
            $table->json('resources')->nullable();
            $table->integer('order')->default(0);
            $table->integer('duration_minutes')->default(0);
            $table->boolean('is_free')->default(false);
        });
    }
};

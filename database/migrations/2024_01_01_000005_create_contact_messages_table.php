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
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact_email');
            $table->string('phone_number');
            $table->text('message');
            $table->enum('issue_related_to', ['course_structure', 'payment', 'other'])->default('other');
            $table->enum('status', ['new', 'read', 'responded'])->default('new');
            $table->timestamps();
            
            // Index for better performance
            $table->index('status');
            $table->index('issue_related_to');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
}; 
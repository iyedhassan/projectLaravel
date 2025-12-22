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
        Schema::create('sessions', function (Blueprint $table) {
            $table->id();

            // Core Session Details
            $table->string('title', 150);
            $table->string('speaker', 100);
            $table->string('location', 100)->default('Online'); // e.g., Discord, Amphi 4, etc.

            // Scheduling and Status
            $table->string('date_scheduled'); // Stored as a formatted string (e.g., "10/11/2025") for display
            $table->string('time_scheduled'); // Stored as a formatted string (e.g., "20:00") for display
            $table->boolean('is_live')->default(false);

            // Filtering Field
            $table->string('topic')->nullable()->index(); // e.g., Algorithms, Data Structures, Techniques

            // Visuals
            $table->string('image_url')->nullable(); // Path to the session's image

            // Timestamps
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};

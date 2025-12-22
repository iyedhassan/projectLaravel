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
        Schema::create('contests', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('platform', 100); // e.g., Codeforces, LeetCode, HackerRank
            $table->string('link')->nullable();

            // Stores the start date and time
            $table->dateTime('start_time');

            $table->unsignedSmallInteger('duration_minutes'); // Duration in minutes
            $table->boolean('is_upcoming')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contests');
    }
};

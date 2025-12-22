<?php

// database/migrations/*_add_details_to_contests_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contests', function (Blueprint $table) {
            // New columns needed by the ContestCard component
            $table->string('type', 50)->nullable()->after('platform'); // e.g., 'Div. 2', 'ABC', 'Global'
            $table->string('rating_change')->nullable()->after('duration_minutes'); // e.g., 'Rated for Div. 2 (1400-1599)'
        });
    }

    public function down(): void
    {
        Schema::table('contests', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('rating_change');
        });
    }
};;

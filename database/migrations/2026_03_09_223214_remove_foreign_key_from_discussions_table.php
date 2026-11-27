<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql' || !Schema::hasTable('discussions')) {
            return;
        }

        Schema::table('discussions', function (Blueprint $table) {
            // Drop the specific foreign key that was hardcoded to the courses table
            // We use the exact naming seen in the SQL error log
            $table->dropForeign('discussions_ibfk_3');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('discussions', function (Blueprint $table) {
            // Optionally restore it (not recommended as it breaks polymorphism)
            // $table->foreign('discussable_id', 'discussions_ibfk_3')->references('id')->on('courses')->onDelete('cascade');
        });
    }
};

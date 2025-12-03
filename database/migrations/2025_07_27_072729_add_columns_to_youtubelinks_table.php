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
        Schema::table('youtubelinks', function (Blueprint $table) {
            //
            $table->string('type', length: 20)->default('admin'); // Add the 'type' column with default value 'admin'
            //$table->dropColumn('status'); // Remove the 'status' column if it exists
            $table->string('status', length: 20)->default('published'); // Add the 'status' column with default value 'active'

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('youtubelinks', function (Blueprint $table) {
            //
            $table->dropColumn('type'); // Remove the 'type' column if it exists

        });
    }
};

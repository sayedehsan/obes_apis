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
        Schema::create('drpdfmaterials', function (Blueprint $table) {
            $table->id();
            $table->string('coverimage', 100)->nullable(); // cover image for the newsletter
            $table->string('title', 100)->nullable();
            $table->string('short_summary', 255)->nullable();
            $table->string('pdflink', 100)->nullable();
            $table->string('upby', 50)->nullable(); // User who uploaded the newsletter
            $table->date('published_date')->nullable(); // Date when the newsletter was published
            $table->string('status', 10)->default('draft'); // Default status to 'published'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drpdfmaterials');
    }
};

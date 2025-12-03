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
        Schema::create('bmis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->foreign('user_id')->references('id')->on('ousers')->onDelete('cascade');
            $table->decimal('weight', 5, 2); // Weight in kg
            $table->decimal('height', 5, 2); // Height in meters
            $table->decimal('bmi', 5, 2); // Body Mass Index
            $table->string('category'); // BMI category (e.g., Underweight, Normal weight, Overweight, Obesity)
            $table->date('recorded_at')->useCurrent(); // Current Date when the BMI was recorded
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bmis');
    }
};

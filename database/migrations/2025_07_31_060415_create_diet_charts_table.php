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
        Schema::create('diet_charts', function (Blueprint $table) {
            $table->id();
            // for both english and bangla [calory, breakfast, morning snacks, lunch, afternootsnacks, dinner, sleepmilk]
            $table->string('calorybn',length: 10)->default(0); // Calorie intake
            $table->Integer('caloryen')->default(0); // Calorie intake in English

            $table->json('breakfastbn')->nullable(); // Breakfast items
            $table->json('breakfasten')->nullable(); // Breakfast items in English

            $table->json('morn_snacksbn')->nullable(); // Morning snacks items
            $table->json('morn_snacksen')->nullable(); // Morning snacks items in English

            $table->json('lunchbn')->nullable(); // Lunch items
            $table->json('lunchen')->nullable(); // Lunch items in English

            $table->json('anoon_snacksbn')->nullable(); // Afternoon snacks items
            $table->json('anoon_snacksen')->nullable(); // Afternoon snacks items in English

            $table->json('dinnerbn')->nullable(); // Dinner items
            $table->json('dinneren')->nullable(); // Dinner items in English

            $table->json('sleep_milkbn')->nullable(); // Sleep milk items
            $table->json('sleep_milken')->nullable(); // Sleep milk items in English


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diet_charts');
    }
};

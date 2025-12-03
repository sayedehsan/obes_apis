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
        Schema::create('my7steps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->foreign('user_id')->references('id')->on('ousers')->onDelete('cascade');
            $table->string('sugary_drinks',length: 3)->nullable(); // 0 Sugary drinks consumption
            $table->string('exercise',length: 3)->nullable(); // 1hr Exercise frequency
            $table->string('screentime',length: 3)->nullable(); // 2hr Screen time
            $table->string('meals',length: 3)->nullable(); // 3 main meals
            $table->string('treatment',length: 3)->nullable(); // 4 Pillars of Treatment
            $table->string('fruitveg',length: 3)->nullable(); // Yes No 5 Fruits&veg consumption
            $table->string('sleep',length: 3)->nullable(); // 6 hours sleep min
            $table->date('recorded_at')->useCurrent(); // Current Date when the BMI was recorded
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('my7steps');
    }
};

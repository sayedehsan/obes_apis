<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
         Schema::create('drqansjsons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->foreign('user_id')->references('id')->on('ousers')->onDelete('cascade');
            $table->string('mobile', 15)->nullable();
            $table->string('email', 255)->nullable();
            $table->tinyInteger('age')->nullable();
            $table->string('gender', 10)->nullable();
            $table->tinyInteger('weight')->nullable();
            $table->tinyInteger('height')->nullable();
            $table->decimal('bmi', 5, 2)->nullable();
            $table->string('obesity_category', 20)->nullable();
            $table->decimal('calory', 8, 2)->nullable();
            $table->json('ansjson');
            $table->string('langtype', 8)->default('english');
            $table->string('ansby', 30)->default('admin');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qansjsons');
    }
};

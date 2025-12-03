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
        Schema::create('qans_indis', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('user_id')->index();
            $table->foreign('user_id')->references('id')->on('ousers')->onDelete('cascade');
            $table->integer('ansjsonid');
            $table->integer('qid');
            $table->longText('qans')->nullable();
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
        Schema::dropIfExists('qans_indis');
    }
};

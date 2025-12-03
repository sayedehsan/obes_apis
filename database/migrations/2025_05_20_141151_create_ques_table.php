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
        Schema::create('ques', function (Blueprint $table) {
            $table->id('qid');
            // Foreign Key
            $table->unsignedBigInteger('catid');
            $table->foreign('catid')->references('catid')->on('qcats')->onDelete('cascade');
            // $table->unsignedBigInteger('catid');
            $table->string('qeng', 255);
            $table->string('qbang', 255);
            $table->string('qatype', 30);
            $table->text('qaoptioneng')->nullable();
            $table->text('qaoptionbng')->nullable();
            $table->string('qstatus', 30)->default('draft'); // draft, published, archived
            $table->string('qby', 30)->default('admin'); // who created the question
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ques');
    }
};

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
        Schema::create('faqs', function (Blueprint $table) {
            //$table->id('faqid'); // Primary key for FAQ Dafault id
            $table->integer('faqid')->autoIncrement(); // Auto-incrementing integer as primary key
            $table->string('faqen', 255);
            $table->string('fansen', 255);
            $table->string('faqbn', 255);
            $table->string('fansbn', 255);
            //$table->sting('faqcat', 50)->default('general'); // Category of FAQ, e.g., general, technical, etc.
            $table->string('faqby', 30)->default('admin'); // User who created the FAQ
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};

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
    { // Create the obes_edus table
        Schema::create('obes_edus', function (Blueprint $table) {
            $table->id();
            $table->string('category',length: 6)->comment('Adult/Both/Child');
            $table->string('modnum',length: 3)->comment('module numberM1/M2/M3 etc');
            $table->string('modtype',length: 30)->comment('module type Education/Assessment etc');
            $table->string('topic_bangla',length: 200)->nullable()->comment('module name in bangla');
            $table->string('topic',length: 100)->comment('module name');
            $table->string('modtype_bangla',length: 100)->nullable()->comment('module type in bangla');
            $table->string('mimage',length: 100)->nullable()->comment('module image URL');
            $table->string('modinfo',length: 255)->comment('module information');
            $table->string('modinfo_bangla',length: 500)->nullable()->comment('module information in bangla');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obes_edus');
    }
};

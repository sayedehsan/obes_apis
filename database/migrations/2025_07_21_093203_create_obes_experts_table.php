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
        Schema::create('obes_experts', function (Blueprint $table) {
            $table->id();
            $table->string('drname', 100)->nullable();
            $table->string('drimg', 100)->nullable();
            $table->string('hospital', 100)->nullable();
            $table->string('designation', 100)->nullable();
            $table->string('add_desig', 100)->nullable();
            $table->string('add_org', 100)->nullable();
            $table->string('email', 60)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('status', 15)->default('active'); // Default status to 'active', Set others
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obes_experts');
    }
};

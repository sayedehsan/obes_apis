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
        Schema::table('qansjsons', function (Blueprint $table) {
            // new columns to be added phone, address, age, gender, height, Bmi, obesity_category, calory
            $table->string('mobile', 15)->nullable()->after('user_id');
            $table->string('email', 255)->nullable()->after('mobile');
            $table->tinyInteger('age')->nullable()->after('email');
            $table->string('gender', 10)->nullable()->after('age');
            $table->tinyInteger('weight')->nullable()->after('gender');
            $table->tinyInteger('height')->nullable()->after('weight');
            $table->decimal('bmi', 5, 2)->nullable()->after('height');
            $table->string('obesity_category', 20)->nullable()->after('bmi');
            $table->decimal('calory', 8, 2)->nullable()->after('obesity_category');



        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qansjson', function (Blueprint $table) {
            //

        });
    }
};

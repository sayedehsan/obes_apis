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
        Schema::create('ousers', function (Blueprint $table) {
            $table->id();
            $table->string('role', 7)->default('user');
            $table->string('bmdc', 20)->default('NA');
            $table->string('fulname', 100);
            $table->string('ogender', 10)->nullable();
            $table->date('dob')->nullable();
            $table->string('ccode', 5)->nullable();
            $table->string('smsmobile', 20)->unique();
            $table->string('logmobile', 20)->unique();
            $table->string('logemail', 100)->unique();
            $table->string('password', 200);
            $table->string('remember_token', 100)->nullable();
            $table->string('status', 10)->default('active');
            $table->string('imgpath', 100)->default('images/ousers/default.png');
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
        });

        // Schema::create('password_reset_tokens', function (Blueprint $table) {
        // $table->string('email')->primary();
        // $table->string('token');
        // $table->timestamp('created_at')->nullable();
        // });

        // Schema::create('sessions', function (Blueprint $table) {
        // $table->string('id')->primary();
        // $table->foreignId('user_id')->nullable()->index();
        // $table->string('ip_address', 45)->nullable();
        // $table->text('user_agent')->nullable();
        // $table->longText('payload');
        // $table->integer('last_activity')->index();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('ousers');
    Schema::dropIfExists('password_reset_tokens');
    Schema::dropIfExists('sessions');
}
};

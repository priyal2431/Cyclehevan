<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('registers', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('verification_token')->nullable();
        $table->timestamp('verified_at')->nullable();
        $table->string('mobile')->nullable();
        $table->string('profile_photos')->nullable();
        $table->string('password');
        $table->boolean('is_verified')->default(false);
        $table->string('user_type')->default('user');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registers');
    }
};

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
        Schema::create('registers', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                  // User full name
            $table->string('email')->unique();                       // Email (unique)
            $table->string('verification_token')->nullable();        // Email verification token
            $table->timestamp('verified_at')->nullable();            // Email verified time
            $table->string('mobile', 20)->nullable();                // Mobile number
            $table->string('address', 500)->nullable();              // Full address
            $table->string('city', 100)->nullable();                 // City
            $table->string('state', 100)->nullable();                // State
            $table->string('pincode', 10)->nullable();               // Pincode
            $table->enum('gender', ['male','female','other'])->nullable(); // Gender
            $table->string('profile_photos')->nullable();            // Profile photo path
            $table->string('password');                              // Hashed password
            $table->boolean('is_verified')->default(false);          // Email verified or not
            $table->string('user_type')->default('user');            // user / admin
            $table->timestamps();                                    // created_at, updated_at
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

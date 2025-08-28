<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Basic product info
            $table->string('name');
            $table->string('slug')->unique(); // SEO-friendly URL
            $table->text('description')->nullable();

            // Price & stock
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);

            // Relationships
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            // Image
            $table->string('image')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

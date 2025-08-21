<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart', function (Blueprint $table) {
            $table->id();
            $table->string('user_email');
            $table->string('product_name');
            $table->string('product_img')->nullable();
            $table->decimal('product_price', 10, 2);
            $table->integer('quantity')->default(1);
            $table->decimal('total_price', 10, 2)->virtualAs('product_price * quantity');
            $table->timestamps(); // creates created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
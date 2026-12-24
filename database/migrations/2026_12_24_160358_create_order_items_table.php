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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // سفارش مربوطه
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // محصول خریداری‌شده
            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            // اطلاعات محصول در زمان خرید
            $table->string('product_title');
            $table->unsignedInteger('quantity');

            // قیمت و تخفیف در زمان خرید
            $table->unsignedBigInteger('price');
            $table->unsignedTinyInteger('discount')->default(0);

            // مبلغ نهایی این ردیف
            $table->unsignedBigInteger('subtotal');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};

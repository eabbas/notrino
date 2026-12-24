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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // شناسه یکتای سفارش
            $table->string('order_code')->unique();

            // صاحب سفارش
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // آدرس ارسال
            $table->foreignId('address_id')
                ->constrained('addresses')
                ->restrictOnDelete();

            // وضعیت سفارش
            $table->foreignId('order_status_id')
                ->constrained('order_statuses');

            // وضعیت پرداخت
            $table->foreignId('payment_status_id')
                ->constrained('payment_statuses');

            // مبالغ به تومان
            $table->unsignedBigInteger('total_amount')->default(0);
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->unsignedBigInteger('payable_amount')->default(0);

            // توضیحات سفارش
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

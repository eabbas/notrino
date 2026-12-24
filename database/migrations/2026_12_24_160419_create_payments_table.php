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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // سفارش مربوط به پرداخت
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // درگاه پرداخت
            $table->string('gateway')->default('bitpay');

            // مبلغ پرداخت‌شده
            $table->unsignedBigInteger('amount');

            // شناسه تراکنش درگاه
            $table->string('transaction_id')->nullable();

            // شناسه رسید یا کد پیگیری درگاه
            $table->string('receipt_number')->nullable();

            // زمان پرداخت موفق
            $table->timestamp('paid_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

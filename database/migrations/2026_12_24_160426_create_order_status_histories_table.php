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
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();

            // سفارش مربوطه
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // وضعیت قبلی
            $table->foreignId('from_status_id')
                ->nullable()
                ->constrained('order_statuses');

            // وضعیت جدید
            $table->foreignId('to_status_id')
                ->constrained('order_statuses');

            // شخصی که وضعیت را تغییر داده
            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};

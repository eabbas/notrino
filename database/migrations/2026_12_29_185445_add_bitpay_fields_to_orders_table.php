<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('bitpay_checkout_id')->nullable()->unique();
            $table->string('bitpay_trans_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['bitpay_checkout_id']);
            $table->dropColumn([
                'bitpay_checkout_id',
                'bitpay_trans_id',
            ]);
        });
    }
};

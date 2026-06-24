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
            $table->string('queue_number');
            $table->string('customer_name');
            $table->integer('total_price');
            $table->enum('payment_status', [
                'pending',
                'paid'
            ])->default('pending');

            $table->enum('order_status', [
                'waiting',
                'processing',
                'ready'
            ])->default('waiting');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

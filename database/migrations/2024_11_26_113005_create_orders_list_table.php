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
        Schema::create('orders_list', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->string('payment_status')->default('pending');
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('trade_price', 10, 2)->nullable();
            $table->enum('order_status', ['Unconfirmed', 'Confirmed ', 'In Shipment', 'Delivered','Rejected','Cancelled']);
            $table->integer('billing_address_id');
            $table->date('delivery_date')->nullable();
            $table->string('receiver_name')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders_list');
    }
};

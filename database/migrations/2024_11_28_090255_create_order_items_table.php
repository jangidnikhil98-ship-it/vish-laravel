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
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->unsignedBigInteger('address_id')->nullable();
            $table->integer('quantity')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('trade_price', 10, 2)->nullable();
            $table->decimal('shipping_cost', 10, 2)->nullable();
            $table->date('shipping_date')->nullable();
            $table->string('decline_reason')->nullable();
            $table->text('short_description')->nullable();
            $table->string('tracking_detail')->nullable();
            $table->string('tracking_number')->nullable();
            $table->string('delivery_status');
            $table->enum('supplier_status', ['Confirmed','Declined','Waiting','Unconfirmed','In Shipment','Delivered','Rejected','Cancelled'])->nullable();
            $table->timestamps();
        
            // Foreign key relationships
            $table->foreign('order_id')->references('id')->on('orders_list')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('address_id')->references('id')->on('address')->onDelete('set null');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};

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
        Schema::create('request_offers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('request_id')
                    ->constrained('request_to_market_place')
                    ->onDelete('cascade');

            $table->foreignId('supplier_id')
                    ->constrained('users')
                    ->onDelete('cascade');

            $table->foreignId('buyer_id')
                    ->constrained('users')
                    ->onDelete('cascade');


            $table->string('available_material')->nullable();
            $table->decimal('offer_amount', 10, 2)->nullable();
            $table->string('delivery_from')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('delivery_cost', 10, 2)->nullable();
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_offers');
    }
};

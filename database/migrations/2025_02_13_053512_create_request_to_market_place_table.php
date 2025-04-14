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
        Schema::create('request_to_market_place', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('address_id')->nullable();
            $table->unsignedBigInteger('billing_address_id')->nullable();
            $table->string('material_type')->nullable();
            $table->string('weight')->nullable();
            $table->string('material_stage')->nullable();
            $table->string('dying_condition')->nullable();
            $table->string('additional_requirements')->nullable();
            $table->string('image')->nullable();
            $table->string('country')->nullable();
            $table->string('region')->nullable();
            $table->string('material_origin')->nullable();
            $table->string('price_recommendation')->nullable();
            $table->enum('status', ['Pending','Approved','Active','InShippement','Shipped'])->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();

            // Foreign Keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('address_id')->references('id')->on('address')->onDelete('cascade');
            $table->foreign('billing_address_id')->references('id')->on('billing_address')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_to_market_place');
    }
};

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
        Schema::create('shipping_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('company_name',100)->nullable();
            $table->string('street_name',100)->nullable();
            $table->string('address_info',100)->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('postal_code',10)->nullable();
            $table->string('country_code',5)->nullable();
            $table->string('phone', 15)->nullable();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_details');
    }
};

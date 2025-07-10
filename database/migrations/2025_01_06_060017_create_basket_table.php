<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBasketTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('basket', function (Blueprint $table) {
            $table->id();
            $table->string('guest_id')->nullable();
            $table->string('user_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('address_id')->nullable();
            $table->integer('quantity')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->string('product_type')->nullable();
            $table->string('product_size')->nullable();
            $table->string('front_image_url')->nullable();
            $table->string('back_image_url')->nullable();
            $table->string('front_print_text')->nullable();
            $table->string('back_print_text')->nullable();
            $table->enum('product_mode', ['basket', 'buy_now'])->default('basket');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('basket');
    }
}

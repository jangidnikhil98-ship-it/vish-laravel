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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->nullable();
            $table->string('product_type')->nullable();
            $table->string('product_for')->nullable();
            $table->string('product_name', 191)->nullable();
            $table->string('product_name_slug', 191)->unique()->nullable();
            $table->text('description')->nullable();
            $table->decimal('weight', 15, 2)->comment('kg')->nullable();
            $table->decimal('price', 15, 2)->nullable();
            $table->integer('discount')->default(0)->comment('%');
            $table->integer('width')->nullable();
            $table->string('height')->nullable();
            $table->integer('stock_quantity')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('inactive');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

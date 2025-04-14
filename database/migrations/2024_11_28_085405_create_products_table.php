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
            $table->unsignedBigInteger('user_id');
            $table->string('company_name')->nullable();
            $table->string('pc_id')->nullable();
            $table->string('sku')->nullable();
            $table->decimal('lca_carbon', 15, 2)->comment('kgCO₂eq')->nullable();
            $table->decimal('lca_water', 15, 2)->comment('kg')->nullable();
            $table->decimal('lca_chemical', 15, 2)->comment('kg')->nullable();
            $table->string('product_type')->nullable();
            $table->string('product_name', 191)->nullable();
            $table->text('description')->nullable();
            $table->string('fabric_name', 191)->nullable();
            $table->string('fabric_type')->nullable();
            $table->string('material_type')->nullable();
            $table->string('fabric_formation')->nullable();
            $table->string('fabric_pattern')->nullable();
            $table->string('yarn_name', 50)->nullable();
            $table->string('fibre_type')->nullable();
            $table->string('fibre_name_1')->nullable();
            $table->integer('fibre_1_percentage')->nullable();
            $table->string('fibre_name_2')->nullable();
            $table->integer('fibre_2_percentage')->nullable();
            $table->string('fibre_name_3')->nullable();
            $table->integer('fibre_3_percentage')->nullable();
            $table->string('fibre_name_4')->nullable();
            $table->integer('fibre_4_percentage')->nullable();
            $table->string('fibre_name_5')->nullable();
            $table->integer('fibre_5_percentage')->nullable();
            $table->decimal('weight', 15, 2)->comment('kg')->nullable();
            $table->decimal('price', 15, 2)->nullable();
            $table->decimal('trade_price', 15, 2)->nullable();
            $table->integer('discount')->default(0)->comment('%');
            $table->integer('width')->nullable();
            $table->string('stretch')->nullable();
            $table->string('currency')->nullable();
            $table->string('colour')->nullable();
            $table->string('dyed')->nullable();
            $table->integer('depth_of_shade')->nullable();
            $table->string('country_of_origin')->nullable();
            $table->string('material_certification_1')->nullable();
            $table->string('material_certification_2')->nullable();
            $table->string('material_certification_3')->nullable();
            $table->integer('minimum_order_quantity')->nullable();
            $table->integer('stock_quantity')->nullable();
            $table->boolean('sample_offering')->default(false);
            $table->boolean('sample_in_showroom')->default(false);
            $table->integer('sample_order_quantity')->nullable();
            $table->decimal('sample_price', 15, 2)->nullable();
            $table->string('wash_dry_clean')->nullable();
            $table->boolean('tumble_dry')->default(false);
            $table->string('iron_temperature')->nullable();
            $table->string('bleaching')->nullable();
            $table->string('use_of_fabrics')->nullable();
            $table->text('additional_cleaning_instructions')->nullable();
            $table->string('location_country')->nullable();
            $table->string('location_countrylatlag')->nullable();
            $table->string('location_city_region')->nullable();
            $table->string('location_city_regionlatlang')->nullable();
            $table->text('comment_for_approval')->nullable();
            $table->enum('pc_verified', ['Yes', 'No', 'In Process'])->default('No');
            $table->enum('status', ['APPROVED', 'DECLINED', 'VERIFIED', 'WAITING FOR APPROVAL'])->default('WAITING FOR APPROVAL');
            $table->softDeletes();

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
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

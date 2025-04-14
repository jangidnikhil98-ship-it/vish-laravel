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
        Schema::create('address', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->unsignedBigInteger('user_id'); // Foreign Key
            $table->string('contact_person')->nullable(); 
            $table->string('company_name')->nullable(); 
            $table->string('address_line_1')->nullable(); 
            $table->string('address_line_2')->nullable(); 
            $table->string('city')->nullable(); 
            $table->string('state')->nullable(); 
            $table->string('country')->nullable(); 
            $table->string('postal_code')->nullable();            
            $table->string('country_code')->nullable(); 
            $table->string('phone_number')->nullable(); 
            $table->enum('address_type', ['Home', 'Work', 'Billing', 'Shipping'])->default('Shipping'); // Address Type           
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('landmark')->nullable(); 
            $table->timestamps();
            $table->softDeletes();
            // Foreign Key Constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });



    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('address');
    }
};

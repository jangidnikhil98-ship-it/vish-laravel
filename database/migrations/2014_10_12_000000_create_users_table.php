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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name',100);
            $table->string('last_name',100);
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('job_title',100)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('country')->nullable();
            $table->string('country_latlng')->nullable();
            $table->string('city')->nullable();
            $table->string('city_latlng')->nullable();
            $table->string('country_code',5)->nullable();
            $table->string('profile_img',255)->nullable();
            $table->string('phone', 15)->nullable();
            $table->enum('role', ['super_admin', 'buyer', 'supplier', 'both']);
            $table->boolean('is_email_verify')->default(false);
            $table->unsignedTinyInteger('is_active')->default(1);
            $table->boolean('agreed_to_terms')->default(false);
            $table->boolean('agreed_to_marketing')->default(false);
            $table->string('stripe_customer_id')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->unsignedBigInteger('current_subscription_id')->nullable();
            $table->string('subscription_name')->nullable();
            $table->enum('subscription_type', ['month', 'year']);
            $table->string('xero_contact_id')->nullable();
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

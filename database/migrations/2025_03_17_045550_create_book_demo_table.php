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
        Schema::create('book_demo', function (Blueprint $table) {
            $table->id();
            $table->string('first_name',100);
            $table->string('last_name',100);
            $table->string('email');
            $table->string('country_code',5)->nullable();
            $table->string('phone', 15)->nullable();
            $table->string('company_name',100)->nullable();
            $table->string('job_position',100)->nullable();
            $table->text('request_reason')->nullable();
            $table->date('demo_date'); // Stores the demo date (YYYY-MM-DD)
            $table->string('demo_time');
            $table->enum('status', ['Pending', 'Active', 'Inactive','Completed'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_demo');
    }
};

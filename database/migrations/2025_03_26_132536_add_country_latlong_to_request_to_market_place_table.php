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
        Schema::table('request_to_market_place', function (Blueprint $table) {
            //
            $table->string('country_latlng')->nullable()->after('country');
            $table->string('region_latlng')->nullable()->after('region');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('request_to_market_place', function (Blueprint $table) {
            //
            $table->dropColumn('country_latlng');
            $table->dropColumn('region_latlng');
        });
    }
};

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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_house_no')->after('shipping_phone');
            $table->string('shipping_commune')->after('shipping_house_no');
            $table->string('shipping_district')->after('shipping_commune');
            $table->string('shipping_province')->after('shipping_district');
            $table->dropColumn('shipping_city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_city')->after('shipping_phone');
            $table->dropColumn([
                'shipping_house_no',
                'shipping_commune',
                'shipping_district',
                'shipping_province'
            ]);
        });
    }
};

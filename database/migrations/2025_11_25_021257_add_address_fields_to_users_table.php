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
        Schema::table('users', function (Blueprint $table) {
            $table->string('shipping_receiver_name')->nullable()->after('address');
            $table->string('shipping_receiver_phone')->nullable()->after('shipping_receiver_name');
            $table->text('shipping_address')->nullable()->after('shipping_receiver_phone');
            $table->string('shipping_province')->nullable()->after('shipping_address');
            $table->string('shipping_city')->nullable()->after('shipping_province');
            $table->string('shipping_district')->nullable()->after('shipping_city');
            $table->string('shipping_postal_code')->nullable()->after('shipping_district');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_receiver_name',
                'shipping_receiver_phone',
                'shipping_address',
                'shipping_province',
                'shipping_city',
                'shipping_district',
                'shipping_postal_code',
            ]);
        });
    }
};

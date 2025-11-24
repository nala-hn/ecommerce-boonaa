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
            // Section 1: Customer Information
            $table->string('phone_number')->nullable()->after('guest_email');

            // Section 2: Shipping Address
            $table->string('shipping_receiver_name')->after('guest_address');
            $table->string('shipping_receiver_phone')->nullable()->after('shipping_receiver_name');
            $table->text('shipping_address')->after('shipping_receiver_phone');
            $table->string('shipping_province')->after('shipping_address');
            $table->string('shipping_city')->after('shipping_province');
            $table->string('shipping_district')->after('shipping_city');
            $table->string('shipping_postal_code')->after('shipping_district');
            $table->text('shipping_notes')->nullable()->after('shipping_postal_code');

            // Section 3 & 4: Shipping and Payment
            $table->string('shipping_method')->after('shipping_notes');
            $table->string('payment_method')->after('shipping_method');
            
            // Section 5: Order Summary
            $table->decimal('subtotal', 10, 2)->after('total_amount');
            $table->decimal('shipping_cost', 10, 2)->default(0)->after('subtotal');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('shipping_cost');

            // Section 7: Additional Notes
            $table->text('notes')->nullable()->after('discount_amount');
            
            // Make original guest_address nullable to avoid issues with old data
            $table->text('guest_address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'phone_number',
                'shipping_receiver_name',
                'shipping_receiver_phone',
                'shipping_address',
                'shipping_province',
                'shipping_city',
                'shipping_district',
                'shipping_postal_code',
                'shipping_notes',
                'shipping_method',
                'payment_method',
                'subtotal',
                'shipping_cost',
                'discount_amount',
                'notes',
            ]);
        });
    }
};

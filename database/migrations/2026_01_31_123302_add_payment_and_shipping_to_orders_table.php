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
            $table->string('payment_method')->default('paypal')->after('total');
            $table->string('payment_status')->default('pending')->after('payment_method');
            $table->string('paypal_order_id')->nullable()->after('payment_status');
            $table->string('paypal_capture_id')->nullable()->after('paypal_order_id');
            $table->timestamp('paid_at')->nullable()->after('paypal_capture_id');

            $table->string('shipping_name')->nullable()->after('paid_at');
            $table->string('shipping_email')->nullable()->after('shipping_name');
            $table->string('shipping_phone')->nullable()->after('shipping_email');
            $table->string('shipping_address_line1')->nullable()->after('shipping_phone');
            $table->string('shipping_address_line2')->nullable()->after('shipping_address_line1');
            $table->string('shipping_city')->nullable()->after('shipping_address_line2');
            $table->string('shipping_state')->nullable()->after('shipping_city');
            $table->string('shipping_postal_code')->nullable()->after('shipping_state');
            $table->string('shipping_country')->nullable()->after('shipping_postal_code');

            $table->boolean('requires_shipping')->default(true)->after('shipping_country');

            $table->index('paypal_order_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['paypal_order_id']);
            $table->dropColumn([
                'payment_method', 'payment_status', 'paypal_order_id', 'paypal_capture_id', 'paid_at',
                'shipping_name', 'shipping_email', 'shipping_phone',
                'shipping_address_line1', 'shipping_address_line2', 'shipping_city',
                'shipping_state', 'shipping_postal_code', 'shipping_country',
                'requires_shipping',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite doesn't support ALTER COLUMN, so we recreate the table
        DB::statement('PRAGMA foreign_keys=off');

        // Drop existing index first
        DB::statement('DROP INDEX IF EXISTS orders_paypal_order_id_index');

        // Backup existing data
        DB::statement('CREATE TABLE orders_backup AS SELECT * FROM orders');

        // Drop the old table
        Schema::dropIfExists('orders');

        // Create new table with nullable user_id
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('pending');
            $table->decimal('total', 10, 2);
            $table->string('payment_method')->default('paypal');
            $table->string('payment_status')->default('pending');
            $table->string('paypal_order_id')->nullable()->index();
            $table->string('paypal_capture_id')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('shipping_name')->nullable();
            $table->string('shipping_email')->nullable();
            $table->string('shipping_phone')->nullable();
            $table->string('shipping_address_line1')->nullable();
            $table->string('shipping_address_line2')->nullable();
            $table->string('shipping_city')->nullable();
            $table->string('shipping_state')->nullable();
            $table->string('shipping_postal_code')->nullable();
            $table->string('shipping_country')->nullable();
            $table->boolean('requires_shipping')->default(true);
            $table->timestamps();
        });

        // Restore data
        DB::statement('INSERT INTO orders SELECT * FROM orders_backup');
        DB::statement('DROP TABLE orders_backup');

        DB::statement('PRAGMA foreign_keys=on');
    }

    public function down(): void
    {
        // Not reversible - user_id was originally NOT NULL
    }
};

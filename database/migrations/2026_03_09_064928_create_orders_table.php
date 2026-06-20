<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =============================================================================
// CONSOLIDATED ORDERS TABLE MIGRATION
// Replaces these old migrations (you can DELETE them after running this):
//   - 2026_03_09_064928_create_orders_table.php
//   - 2026_04_27_132214_make_user_id_nullable_in_orders.php
//   - 2026_04_29_045542_add_tracking_fields_to_orders_table.php
//   - 2026_05_01_000001_add_commission_payout_to_orders.php
//   - 2026_05_03_114403_add_safepay_token_to_orders.php
//   - 2026_05_03_115852_add_phone_column_to_orders.php
//
// Since your database was deleted, just run: php artisan migrate:fresh --seed
// All these old migrations will run fine on a clean DB.
// This file is provided for reference only.
// =============================================================================

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // User (nullable = guest checkout supported)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');

            // Order identity
            $table->string('order_number')->unique();

            // Customer info
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->string('customer_phone')->nullable();

            // Shipping
            $table->text('shipping_address');
            $table->string('city')->nullable();
            $table->string('country')->nullable()->default('Pakistan');

            // Financials
            $table->decimal('total_amount', 10, 2);
            $table->decimal('commission_rate', 5, 2)->default(10.00);
            $table->decimal('commission_amount', 10, 2)->default(0.00);
            $table->decimal('vendor_payout', 10, 2)->default(0.00);

            // Payment
            $table->enum('payment_method', ['cod', 'safepay', 'easypaisa', 'bank_transfer'])->default('cod');
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            $table->string('safepay_token')->nullable();

            // Order status
            $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending');

            // Tracking
            $table->string('tracking_number')->nullable();
            $table->string('tracking_company')->nullable();
            $table->timestamp('estimated_delivery')->nullable();
            $table->timestamp('delivered_at')->nullable();

            // Payout
            $table->enum('payout_status', ['pending', 'paid'])->default('pending');
            $table->timestamp('payout_released_at')->nullable();

            // Extra
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

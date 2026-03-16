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
        Schema::table('pack_purchases', function (Blueprint $table) {
            $table->foreignId('payment_method_id')->nullable()->after('payment_method')->constrained()->onDelete('set null');
            $table->foreignId('discount_code_id')->nullable()->after('payment_method_id')->constrained()->onDelete('set null');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('discount_code_id');
            $table->string('gateway_transaction_id')->nullable()->after('discount_amount');
            $table->text('gateway_response')->nullable()->after('gateway_transaction_id');
            $table->string('billing_name')->nullable()->after('gateway_response');
            $table->text('billing_address')->nullable()->after('billing_name');
            $table->string('billing_city', 100)->nullable()->after('billing_address');
            $table->string('billing_state', 100)->nullable()->after('billing_city');
            $table->string('billing_postal_code', 20)->nullable()->after('billing_state');
            $table->string('billing_country', 100)->nullable()->after('billing_postal_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pack_purchases', function (Blueprint $table) {
            $table->dropForeign(['payment_method_id']);
            $table->dropForeign(['discount_code_id']);
            $table->dropColumn([
                'payment_method_id',
                'discount_code_id',
                'discount_amount',
                'gateway_transaction_id',
                'gateway_response',
                'billing_name',
                'billing_address',
                'billing_city',
                'billing_state',
                'billing_postal_code',
                'billing_country',
            ]);
        });
    }
};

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
            if (!Schema::hasColumn('pack_purchases', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0)->after('total_price');
            }
            if (!Schema::hasColumn('pack_purchases', 'discount_code_id')) {
                $table->unsignedBigInteger('discount_code_id')->nullable()->after('discount_amount');
            }
            if (!Schema::hasColumn('pack_purchases', 'billing_name')) {
                $table->string('billing_name')->nullable()->after('credits_granted');
            }
            if (!Schema::hasColumn('pack_purchases', 'billing_address')) {
                $table->text('billing_address')->nullable()->after('billing_name');
            }
            if (!Schema::hasColumn('pack_purchases', 'billing_city')) {
                $table->string('billing_city')->nullable()->after('billing_address');
            }
            if (!Schema::hasColumn('pack_purchases', 'billing_state')) {
                $table->string('billing_state')->nullable()->after('billing_city');
            }
            if (!Schema::hasColumn('pack_purchases', 'billing_postal_code')) {
                $table->string('billing_postal_code')->nullable()->after('billing_state');
            }
            if (!Schema::hasColumn('pack_purchases', 'billing_country')) {
                $table->string('billing_country')->nullable()->after('billing_postal_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pack_purchases', function (Blueprint $table) {
            $table->dropColumn([
                'discount_amount',
                'discount_code_id',
                'billing_name',
                'billing_address',
                'billing_city',
                'billing_state',
                'billing_postal_code',
                'billing_country'
            ]);
        });
    }
};

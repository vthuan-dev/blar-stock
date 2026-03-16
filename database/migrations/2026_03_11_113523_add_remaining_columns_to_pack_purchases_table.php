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
            if (!Schema::hasColumn('pack_purchases', 'pack_id')) {
                $table->unsignedBigInteger('pack_id')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('pack_purchases', 'license_type')) {
                $table->enum('license_type', ['standard', 'enhanced'])->default('standard')->after('pack_id');
            }
            if (!Schema::hasColumn('pack_purchases', 'quantity')) {
                $table->integer('quantity')->default(1)->after('license_type');
            }
            if (!Schema::hasColumn('pack_purchases', 'base_price')) {
                $table->decimal('base_price', 10, 2)->default(0)->after('quantity');
            }
            if (!Schema::hasColumn('pack_purchases', 'license_upgrade_price')) {
                $table->decimal('license_upgrade_price', 10, 2)->default(0)->after('base_price');
            }
            if (!Schema::hasColumn('pack_purchases', 'total_price')) {
                $table->decimal('total_price', 10, 2)->default(0)->after('license_upgrade_price');
            }
            if (!Schema::hasColumn('pack_purchases', 'credits_granted')) {
                $table->integer('credits_granted')->default(0)->after('payment_status');
            }
            if (!Schema::hasColumn('pack_purchases', 'purchased_at')) {
                $table->timestamp('purchased_at')->nullable()->after('credits_granted');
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
                'pack_id',
                'license_type',
                'quantity',
                'base_price',
                'license_upgrade_price',
                'total_price',
                'credits_granted',
                'purchased_at'
            ]);
        });
    }
};

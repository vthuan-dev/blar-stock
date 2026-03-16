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
            if (Schema::hasColumn('pack_purchases', 'purchased_at')) {
                $table->dropColumn('purchased_at');
            }
        });
    }
};

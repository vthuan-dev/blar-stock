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
        // This project uses a single-row settings table (columns = settings), not key/value rows.
        if (!Schema::hasColumn('settings', 'enhanced_license_fee')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->decimal('enhanced_license_fee', 10, 2)->default(145.00)->after('updated_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('settings', 'enhanced_license_fee')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('enhanced_license_fee');
            });
        }
    }
};

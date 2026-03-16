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
        Schema::table('downloads', function (Blueprint $table) {
            if (!Schema::hasColumn('downloads', 'resolution_id')) {
                // Sử dụng image_file_id vì bảng của bạn dùng cột này thay vì image_id
                $afterColumn = Schema::hasColumn('downloads', 'image_file_id') ? 'image_file_id' : 'id';
                $table->bigInteger('resolution_id')->unsigned()->null()->after($afterColumn);
            }
            if (!Schema::hasColumn('downloads', 'base_price')) {
                $table->decimal('base_price', 10, 2)->default(0)->after('resolution_id');
            }
            if (!Schema::hasColumn('downloads', 'enhanced_fee')) {
                $table->decimal('enhanced_fee', 10, 2)->default(0)->after('base_price');
            }
            if (!Schema::hasColumn('downloads', 'total_price')) {
                $table->decimal('total_price', 10, 2)->default(0)->after('enhanced_fee');
            }
            if (!Schema::hasColumn('downloads', 'has_enhanced_license')) {
                $table->boolean('has_enhanced_license')->default(false)->after('total_price');
            }
        });
        
        // Update existing records to have license_type='standard' if NULL
        DB::table('downloads')
            ->whereNull('license_type')
            ->update(['license_type' => 'standard']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('downloads', function (Blueprint $table) {
            $table->dropColumn(['resolution_id', 'base_price', 'enhanced_fee', 'total_price', 'has_enhanced_license']);
        });
    }
};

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
        Schema::table('resolutions', function (Blueprint $table) {
            // Add name and slug if they don't exist
            if (!Schema::hasColumn('resolutions', 'name')) {
                $table->string('name')->after('id');
            }
            if (!Schema::hasColumn('resolutions', 'slug')) {
                $table->string('slug')->unique()->after('name');
            }
            if (!Schema::hasColumn('resolutions', 'status')) {
                $table->tinyInteger('status')->default(1)->after('slug');
            }
            
            // Add base_price column
            $table->decimal('base_price', 10, 2)->default(0.00)->after('status');
            
            // Add indexes
            $table->index('base_price');
            $table->index('status');
            $table->index('slug');
        });
        
        // Seed default prices for existing resolutions
        DB::table('resolutions')->updateOrInsert(
            ['slug' => 'sd'],
            ['name' => 'SD', 'base_price' => 49.00, 'status' => 1]
        );
        
        DB::table('resolutions')->updateOrInsert(
            ['slug' => 'hd'],
            ['name' => 'HD', 'base_price' => 79.00, 'status' => 1]
        );
        
        DB::table('resolutions')->updateOrInsert(
            ['slug' => '4k'],
            ['name' => '4K', 'base_price' => 129.00, 'status' => 1]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resolutions', function (Blueprint $table) {
            $table->dropIndex(['base_price']);
            $table->dropColumn('base_price');
        });
    }
};

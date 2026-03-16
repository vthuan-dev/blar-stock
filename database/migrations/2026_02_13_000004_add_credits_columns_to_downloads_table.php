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
            $table->unsignedBigInteger('pack_purchase_id')->nullable()->after('author_id')->comment('Pack purchase used for this download');
            $table->enum('license_type', ['standard', 'enhanced', 'free'])->default('free')->after('pack_purchase_id');
            $table->integer('credits_used')->default(0)->after('license_type')->comment('Credits used (1 for pack download, 0 for free)');
            
            $table->foreign('pack_purchase_id')->references('id')->on('pack_purchases')->onDelete('set null');
            $table->index('pack_purchase_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('downloads', function (Blueprint $table) {
            $table->dropForeign(['pack_purchase_id']);
            $table->dropColumn(['pack_purchase_id', 'license_type', 'credits_used']);
        });
    }
};

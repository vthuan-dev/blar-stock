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
        Schema::create('video_pack_resolutions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pack_id');
            $table->string('resolution_name', 10); // SD, HD, 4K
            $table->decimal('price_per_video', 10, 2);
            $table->decimal('total_price', 10, 2);
            $table->decimal('enhanced_license_price', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            // Foreign key
            $table->foreign('pack_id')->references('id')->on('video_packs')->onDelete('cascade');
            
            // Unique constraint: one price per pack per resolution
            $table->unique(['pack_id', 'resolution_name']);
            
            // Index for faster queries
            $table->index(['pack_id', 'resolution_name', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_pack_resolutions');
    }
};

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
        Schema::create('video_resolutions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50); // SD, HD, 4K
            $table->decimal('base_price', 10, 2); // Base price for single video
            $table->decimal('enhanced_license_price', 10, 2); // Enhanced license fee
            $table->boolean('status')->default(1);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_resolutions');
    }
};
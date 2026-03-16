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
        Schema::create('video_packs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // e.g., "1 Video", "3 Videos Pack"
            $table->integer('quantity'); // 1, 3, 5, 10, 25
            $table->decimal('price', 10, 2); // Price per pack
            $table->decimal('discount_percent', 5, 2)->default(0); // Discount percentage
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_packs');
    }
};
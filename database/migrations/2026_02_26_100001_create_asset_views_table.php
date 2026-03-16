<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_views', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // null for guests
            $table->string('session_id')->nullable(); // for guest tracking
            $table->unsignedBigInteger('image_id');
            $table->timestamp('viewed_at');
            $table->index(['user_id', 'viewed_at']);
            $table->index(['session_id', 'viewed_at']);
            $table->index('image_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_views');
    }
};

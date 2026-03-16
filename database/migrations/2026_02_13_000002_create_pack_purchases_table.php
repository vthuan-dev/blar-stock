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
        Schema::create('pack_purchases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('pack_id');
            $table->enum('license_type', ['standard', 'enhanced'])->default('standard');
            $table->integer('quantity')->comment('Number of images in pack');
            $table->decimal('base_price', 10, 2)->comment('Base pack price');
            $table->decimal('license_upgrade_price', 10, 2)->default(0)->comment('Enhanced license upgrade price');
            $table->decimal('total_price', 10, 2)->comment('Total = base_price + license_upgrade_price');
            $table->enum('payment_method', ['balance', 'gateway'])->default('balance');
            $table->enum('payment_status', ['pending', 'completed', 'failed'])->default('pending');
            $table->string('transaction_id')->nullable()->comment('Payment gateway transaction ID');
            $table->integer('credits_granted')->default(0)->comment('Credits granted to user');
            $table->timestamp('purchased_at')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('pack_id')->references('id')->on('image_packs')->onDelete('cascade');
            
            $table->index('user_id');
            $table->index('pack_id');
            $table->index('payment_status');
            $table->index('purchased_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pack_purchases');
    }
};

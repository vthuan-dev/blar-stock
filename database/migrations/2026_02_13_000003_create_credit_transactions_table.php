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
        Schema::create('credit_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['credit', 'debit'])->comment('credit = add credits, debit = use credits');
            $table->integer('amount')->comment('Number of credits (+/-)');
            $table->integer('balance_before')->comment('Credits before transaction');
            $table->integer('balance_after')->comment('Credits after transaction');
            $table->enum('reference_type', ['purchase', 'download', 'refund', 'admin_adjustment']);
            $table->unsignedBigInteger('reference_id')->comment('ID of purchase/download/etc');
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->index('user_id');
            $table->index('type');
            $table->index('reference_type');
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_transactions');
    }
};

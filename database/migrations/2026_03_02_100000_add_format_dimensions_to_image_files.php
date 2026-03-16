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
        Schema::table('image_files', function (Blueprint $table) {
            $table->integer('width')->nullable()->after('resolution');
            $table->integer('height')->nullable()->after('width');
            $table->string('format', 10)->nullable()->after('height'); // JPG, PNG, GIF, MOV, MP4
            $table->string('mime_type', 50)->nullable()->after('format'); // image/jpeg, video/mp4
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('image_files', function (Blueprint $table) {
            $table->dropColumn(['width', 'height', 'format', 'mime_type']);
        });
    }
};

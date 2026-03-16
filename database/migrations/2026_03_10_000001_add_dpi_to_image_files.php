<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('image_files', function (Blueprint $table) {
            $table->unsignedSmallInteger('dpi')->default(72)->after('height');
        });
    }

    public function down(): void
    {
        Schema::table('image_files', function (Blueprint $table) {
            $table->dropColumn('dpi');
        });
    }
};

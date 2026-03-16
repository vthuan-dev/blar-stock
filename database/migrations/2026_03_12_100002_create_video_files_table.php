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
        Schema::create('video_files', function (Blueprint $table) {
            $table->id();
            $table->string('track_id', 40)->nullable();
            $table->unsignedBigInteger('image_id'); // Link tới video asset trong bảng images
            $table->string('resolution', 10); // '4K', 'HD', 'SD'
            $table->string('file_path'); // Đường dẫn file video
            $table->bigInteger('file_size')->nullable(); // Kích thước file (bytes)
            $table->integer('width'); // Chiều rộng video
            $table->integer('height'); // Chiều cao video
            $table->integer('duration')->nullable(); // Thời lượng video (giây)
            $table->integer('bitrate')->nullable(); // Bitrate video
            $table->decimal('price', 28, 8)->default(0); // Giá cho độ phân giải này
            $table->boolean('is_free')->default(false); // Có miễn phí không
            $table->tinyInteger('status')->default(1); // 1=active, 0=inactive
            $table->timestamps();
            
            // Indexes
            $table->foreign('image_id')->references('id')->on('images')->onDelete('cascade');
            $table->index(['image_id', 'resolution']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_files');
    }
};
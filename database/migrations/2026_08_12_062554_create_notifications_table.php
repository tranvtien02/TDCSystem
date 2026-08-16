<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // Người nhận thông báo
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Hồ sơ liên quan
            $table->foreignId('document_id')
                ->nullable()
                ->constrained('documents')
                ->nullOnDelete();

            // Loại thông báo
            $table->string('type', 50);

            // Tiêu đề
            $table->string('title', 255);

            // Nội dung
            $table->text('message');

            // Đã đọc chưa
            $table->boolean('is_read')->default(false);

            // Thời gian đọc
            $table->dateTime('read_at')->nullable();

            $table->timestamps();

            $table->index('user_id');
            $table->index('document_id');
            $table->index('is_read');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
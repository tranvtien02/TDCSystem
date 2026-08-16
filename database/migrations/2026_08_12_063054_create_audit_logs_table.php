<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // Người thực hiện hành động
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Hành động
            $table->string('action', 50);

            // Bảng dữ liệu bị tác động
            $table->string('table_name', 100)->nullable();

            // ID bản ghi bị tác động
            $table->unsignedBigInteger('record_id')->nullable();

            // Mô tả hành động
            $table->text('description')->nullable();

            // Dữ liệu trước khi thay đổi
            $table->json('old_values')->nullable();

            // Dữ liệu sau khi thay đổi
            $table->json('new_values')->nullable();

            // Địa chỉ IP
            $table->string('ip_address', 45)->nullable();

            // User Agent
            $table->text('user_agent')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index('user_id');
            $table->index('action');
            $table->index(['table_name', 'record_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_histories', function (Blueprint $table) {
            $table->id();

            // Hồ sơ
            $table->foreignId('document_id')
                ->constrained('documents')
                ->cascadeOnDelete();

            // Người thực hiện
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Trạng thái trước
            $table->foreignId('from_state_id')
                ->nullable()
                ->constrained('workflow_states')
                ->restrictOnDelete();

            // Trạng thái sau
            $table->foreignId('to_state_id')
                ->constrained('workflow_states')
                ->restrictOnDelete();

            // Ghi chú
            $table->text('note')->nullable();

            // Thời điểm thực hiện
            $table->dateTime('created_at');

            $table->index('document_id');
            $table->index('user_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_histories');
    }
};
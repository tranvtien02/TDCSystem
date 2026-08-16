<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();

            // Hồ sơ được phân công
            $table->foreignId('document_id')
                ->constrained('documents')
                ->cascadeOnDelete();

            // Người được giao xử lý
            $table->foreignId('assigned_to')
                ->constrained('users')
                ->restrictOnDelete();

            // Người thực hiện phân công
            $table->foreignId('assigned_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Thời gian phân công
            $table->dateTime('assigned_at');

            // Hạn xử lý
            $table->dateTime('due_at')->nullable();

            // Thời gian hoàn thành
            $table->dateTime('completed_at')->nullable();

            // Ghi chú
            $table->text('note')->nullable();

            $table->timestamps();

            $table->index('document_id');
            $table->index('assigned_to');
            $table->index('assigned_by');
            $table->index('due_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
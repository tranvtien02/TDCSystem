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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            // Sinh viên nộp hồ sơ
            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            // Loại hồ sơ
            $table->foreignId('document_type_id')
                ->constrained('document_types')
                ->restrictOnDelete();

            // Trạng thái hiện tại
            $table->foreignId('workflow_state_id')
                ->constrained('workflow_states')
                ->restrictOnDelete();

            // Mã hồ sơ
            $table->string('document_code', 30)->unique();

            // Mã dùng để tạo/tra cứu QR
            $table->string('qr_code', 100)->unique()->nullable();

            // Tiêu đề hồ sơ
            $table->string('title', 255);

            // Nội dung / ghi chú
            $table->text('content')->nullable();

            // Thời gian
            $table->dateTime('submitted_at')->nullable();
            $table->dateTime('due_at')->nullable();
            $table->dateTime('completed_at')->nullable();

            $table->timestamps();

            // Index
            $table->index('workflow_state_id');
            $table->index('submitted_at');
            $table->index('due_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
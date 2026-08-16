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
        Schema::create('workflow_transitions', function (Blueprint $table) {
            $table->id();
// Trạng thái hiện tại
            $table->foreignId('from_state_id')
                ->constrained('workflow_states')
                ->restrictOnDelete();

            // Trạng thái muốn chuyển tới
            $table->foreignId('to_state_id')
                ->constrained('workflow_states')
                ->restrictOnDelete();

            // Role được phép thực hiện chuyển trạng thái
            $table->foreignId('role_id')
                ->constrained('roles')
                ->restrictOnDelete();

            // Tên hành động hiển thị trên nút
            $table->string('action', 100);

            // Mô tả
            $table->text('description')->nullable();

            $table->timestamps();

            // Không cho tạo cùng một transition 2 lần
            $table->unique([
                'from_state_id',
                'to_state_id',
                'role_id',
            ]);
                });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflow_transitions');
    }
};

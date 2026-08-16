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
        Schema::create('workflow_states', function (Blueprint $table) {
            $table->id();
            // Mã trạng thái
            $table->string('code', 50)->unique();

            // Tên trạng thái hiển thị
            $table->string('name', 100);

            // Mô tả
            $table->text('description')->nullable();

            // Trạng thái bắt đầu của quy trình
            $table->boolean('is_initial')->default(false);

            // Trạng thái kết thúc
            $table->boolean('is_final')->default(false);

            $table->timestamps();

            $table->index('is_initial');
            $table->index('is_final');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflow_states');
    }
};

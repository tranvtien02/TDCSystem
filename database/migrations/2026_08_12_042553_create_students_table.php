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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('mssv', 20)->unique();
    $table->string('middle_name', 100)->nullable();
    $table->string('first_name', 50);
    $table->string('date_of_birth', 100)->nullable();
    $table->string('place_of_birth', 100)->nullable();
        $table->string('class_name', 50)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

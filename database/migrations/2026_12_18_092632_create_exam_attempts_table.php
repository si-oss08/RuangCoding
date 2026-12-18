<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_session_id')->constrained('exam_sessions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->string('attendance_status', 30)->default('belum_mulai');
            $table->timestamp('attendance_verified_at')->nullable();
            $table->unsignedSmallInteger('extra_minutes')->default(0);
            $table->timestamps();

            $table->unique(['exam_session_id', 'user_id']);
            $table->index(['user_id', 'attendance_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_attempts');
    }
};

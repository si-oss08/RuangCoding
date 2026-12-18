<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_attempt_id')->unique()->constrained('exam_attempts')->cascadeOnDelete();
            $table->unsignedTinyInteger('fungsi');
            $table->unsignedTinyInteger('kode');
            $table->unsignedTinyInteger('uiux');
            $table->unsignedTinyInteger('kreatif');
            $table->decimal('total', 5, 2);
            $table->text('dosen_note')->nullable(); // PRIVAT dosen
            $table->text('student_comment')->nullable();
            $table->foreignId('graded_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};

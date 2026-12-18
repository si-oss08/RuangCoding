<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->string('exam_code', 16);
            $table->unsignedSmallInteger('duration_minutes');
            $table->string('status', 20)->default('draft'); // draft|open|closed
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedTinyInteger('late_threshold_minutes')->default(10);
            $table->timestamps();

            $table->index(['kelas_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_sessions');
    }
};

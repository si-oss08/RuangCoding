<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('subject', 150);
            $table->string('class_code', 16)->unique();
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['dosen_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};

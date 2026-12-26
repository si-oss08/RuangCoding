<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lepas skema lama (ujian per kelas) dengan urutan aman terhadap foreign key.
        Schema::dropIfExists('grades');
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('exam_attempts');
        Schema::dropIfExists('exam_sessions');

        if (Schema::hasColumn('users', 'kelas_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('kelas_id');
            });
        }

        Schema::dropIfExists('kelas');

        DB::table('users')->where('role', 'dosen')->update(['role' => 'penyelenggara']);
        DB::table('users')->where('role', 'mahasiswa')->update(['role' => 'peserta']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('peserta')->change();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyelenggara_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('slug', 180)->unique();
            $table->string('category', 40);
            $table->text('description');
            $table->string('venue', 200);
            $table->string('mode', 20)->default('offline'); // offline|online|hybrid
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->dateTime('registration_deadline');
            $table->unsignedInteger('quota')->nullable();
            $table->string('status', 20)->default('draft'); // draft|published|ongoing|completed|cancelled
            $table->string('event_code', 16)->unique();
            $table->boolean('is_competition')->default(false);
            $table->timestamp('submission_deadline')->nullable();
            $table->boolean('is_result_published')->default(false);
            $table->string('checkin_code', 16)->nullable();
            $table->timestamp('checkin_opened_at')->nullable();
            $table->timestamp('checkin_closes_at')->nullable();
            $table->unsignedSmallInteger('late_threshold_minutes')->default(15);
            $table->timestamps();

            $table->index(['penyelenggara_id', 'status']);
            $table->index(['status', 'starts_at']);
        });

        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('ticket_code', 20)->unique();
            $table->string('status', 20)->default('confirmed'); // confirmed|cancelled
            $table->dateTime('registered_at');
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->string('attendance_status', 30)->default('belum_hadir'); // belum_hadir|hadir|terlambat|tidak_hadir|izin
            $table->timestamp('attendance_verified_at')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'user_id']);
            $table->index(['user_id', 'status']);
            $table->index(['event_id', 'status']);
        });

        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_registration_id')->unique()->constrained('event_registrations')->cascadeOnDelete();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->string('live_url', 500);
            $table->string('repo_url', 500);
            $table->string('zip_path')->nullable();
            $table->string('zip_original_name')->nullable();
            $table->unsignedInteger('zip_size')->nullable();
            $table->dateTime('submitted_at');
            $table->timestamps();
        });

        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_registration_id')->unique()->constrained('event_registrations')->cascadeOnDelete();
            $table->unsignedTinyInteger('innovation');
            $table->unsignedTinyInteger('functionality');
            $table->unsignedTinyInteger('code_quality');
            $table->unsignedTinyInteger('presentation');
            $table->decimal('total', 5, 2);
            $table->text('private_note')->nullable(); // PRIVAT juri
            $table->text('participant_feedback')->nullable();
            $table->foreignId('scored_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scores');
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('event_registrations');
        Schema::dropIfExists('events');

        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('subject', 150);
            $table->string('class_code', 16)->unique();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('kelas_id')->nullable()->after('role')->constrained('kelas')->nullOnDelete();
            $table->string('role', 20)->default('mahasiswa')->change();
        });

        DB::table('users')->where('role', 'penyelenggara')->update(['role' => 'dosen']);
        DB::table('users')->where('role', 'peserta')->update(['role' => 'mahasiswa']);
    }
};

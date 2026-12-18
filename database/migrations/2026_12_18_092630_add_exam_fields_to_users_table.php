<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('npm', 30)->nullable()->unique()->after('email');
            $table->string('role', 20)->default('mahasiswa')->after('npm');
            $table->foreignId('kelas_id')->nullable()->after('role')->constrained('kelas')->nullOnDelete();
            $table->boolean('must_change_password')->default(false)->after('password');
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kelas_id');
            $table->dropColumn(['npm', 'role', 'must_change_password']);
            $table->string('email')->nullable(false)->change();
        });
    }
};

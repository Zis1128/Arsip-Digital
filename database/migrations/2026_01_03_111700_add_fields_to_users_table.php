<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nip')->nullable()->unique()->after('email');
            $table->string('phone')->nullable()->after('nip');
            $table->string('position')->nullable()->after('phone'); // Jabatan
            $table->enum('role', ['admin', 'kepala_tu', 'staff_tu', 'viewer'])->default('staff_tu')->after('position');
            $table->boolean('is_active')->default(true)->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nip', 'phone', 'position', 'role', 'is_active']);
        });
    }
};
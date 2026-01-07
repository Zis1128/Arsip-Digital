<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengaturan')->unique();
            $table->string('kode')->unique();
            $table->text('deskripsi')->nullable();
            $table->json('email_tujuan'); // Array of emails
            $table->boolean('is_active')->default(true);
            $table->enum('jenis_notifikasi', [
                'surat_masuk',
                'surat_keluar',
                'disposisi',
                'semua'
            ])->default('semua');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_settings');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keluars', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_agenda')->unique();
            $table->string('nomor_surat')->unique();
            $table->date('tanggal_surat');
            $table->string('tujuan');
            $table->string('perihal');
            $table->text('isi_ringkas')->nullable();
            $table->foreignId('kategori_id')->constrained('kategori_arsips')->onDelete('cascade');
            $table->enum('tingkat_kepentingan', ['biasa', 'penting', 'segera', 'rahasia'])->default('biasa');
            $table->enum('status', ['draft', 'menunggu_ttd', 'terkirim', 'arsip'])->default('draft');
            $table->text('keterangan')->nullable();
            $table->foreignId('penandatangan_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('tanggal_kirim')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keluars');
    }
};
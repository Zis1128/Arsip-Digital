<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_dokumens', function (Blueprint $table) {
            $table->id();
            $table->string('kode_arsip')->unique();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->foreignId('kategori_id')->constrained('kategori_arsips')->onDelete('cascade');
            $table->enum('jenis_dokumen', ['sk', 'memo', 'nota_dinas', 'laporan', 'surat', 'lainnya'])->default('lainnya');
            $table->date('tanggal_dokumen');
            $table->string('nomor_dokumen')->nullable();
            $table->enum('tingkat_keamanan', ['publik', 'internal', 'terbatas', 'rahasia'])->default('internal');
            $table->integer('tahun_arsip');
            $table->string('lokasi_fisik')->nullable();
            $table->text('tags')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_dokumens');
    }
};
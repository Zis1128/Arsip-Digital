<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_surats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_template');
            $table->string('kode_template')->unique();
            $table->enum('jenis', ['surat_masuk', 'surat_keluar'])->default('surat_keluar');
            $table->foreignId('kategori_id')->constrained('kategori_arsips')->onDelete('cascade');
            $table->text('deskripsi')->nullable();
            $table->string('format_nomor'); // Format: {nomor}/{kode}/{instansi}/{bulan}/{tahun}
            $table->integer('nomor_terakhir')->default(0);
            $table->text('isi_template')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_surats');
    }
};
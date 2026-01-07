<?php

namespace Database\Seeders;

use App\Models\ArsipDokumen;
use App\Models\Disposisi;
use App\Models\KategoriArsip;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get users
        $admin = User::where('email', 'admin@smkypi2.sch.id')->first();
        $kepalaTU = User::where('email', 'kepalatu@smkypi2.sch.id')->first();
        $staff1 = User::where('email', 'staff1@smkypi2.sch.id')->first();
        $staff2 = User::where('email', 'staff2@smkypi2.sch.id')->first();

        // Get categories
        $kategoriAdm = KategoriArsip::where('kode', 'ADM')->first();
        $kategoriKeu = KategoriArsip::where('kode', 'KEU')->first();
        $kategoriAkd = KategoriArsip::where('kode', 'AKD')->first();

        // 1. SURAT MASUK DUMMY
        $suratMasuk = SuratMasuk::create([
            'nomor_agenda' => 'SM-' . date('Ymd') . '-001',
            'nomor_surat' => '001/DIN/DISDIK-LT/I/2025',
            'tanggal_surat' => now()->subDays(2),
            'tanggal_diterima' => now()->subDays(1),
            'pengirim' => 'Dinas Pendidikan Lampung Timur',
            'perihal' => 'Undangan Rapat Koordinasi Kepala Sekolah SMK Se-Lampung Timur',
            'isi_ringkas' => 'Mengundang Kepala Sekolah untuk menghadiri rapat koordinasi dalam rangka persiapan Penilaian Kinerja SMK tahun 2025. Rapat akan dilaksanakan pada tanggal 10 Januari 2025 pukul 09.00 WIB di Aula Dinas Pendidikan.',
            'kategori_id' => $kategoriAdm->id,
            'tingkat_kepentingan' => 'penting',
            'status' => 'disposisi',
            'keterangan' => 'Kepala Sekolah diminta untuk hadir tepat waktu',
            'penerima_id' => $kepalaTU->id,
            'created_by' => $staff1->id,
        ]);

        echo "✅ Surat Masuk created: {$suratMasuk->nomor_agenda}\n";

        // 2. DISPOSISI DUMMY (untuk surat masuk di atas)
        $disposisi = Disposisi::create([
            'surat_masuk_id' => $suratMasuk->id,
            'dari_user_id' => $kepalaTU->id,
            'kepada_user_id' => $staff2->id,
            'tanggal_disposisi' => now(),
            'isi_disposisi' => 'Mohon untuk:
1. Konfirmasi kehadiran Kepala Sekolah
2. Siapkan dokumen pendukung terkait kinerja SMK tahun 2024
3. Koordinasikan dengan Wakil Kepala Sekolah bidang Kurikulum
4. Laporan hasil rapat disampaikan paling lambat H+1',
            'sifat' => 'segera',
            'catatan' => 'Segera ditindaklanjuti karena rapat tinggal beberapa hari lagi',
            'status' => 'dibaca',
            'dibaca_at' => now()->addHour(),
        ]);

        echo "✅ Disposisi created untuk surat: {$suratMasuk->nomor_agenda}\n";

        // 3. SURAT KELUAR DUMMY
        $suratKeluar = SuratKeluar::create([
            'nomor_agenda' => 'SK-' . date('Ymd') . '-001',
            'nomor_surat' => '001/SK/SMKYPI2/I/2025',
            'tanggal_surat' => now(),
            'tujuan' => 'Seluruh Guru dan Staff SMKS Islam YPI 2 Way Jepara',
            'perihal' => 'Surat Keputusan Pembentukan Panitia Ujian Akhir Semester Genap 2024/2025',
            'isi_ringkas' => 'Menetapkan susunan panitia pelaksana Ujian Akhir Semester (UAS) Genap Tahun Pelajaran 2024/2025 yang akan dilaksanakan pada tanggal 15-22 Januari 2025.',
            'kategori_id' => $kategoriAkd->id,
            'tingkat_kepentingan' => 'penting',
            'status' => 'menunggu_ttd',
            'keterangan' => 'Menunggu tanda tangan Kepala Sekolah',
            'penandatangan_id' => $admin->id,
            'tanggal_kirim' => null,
            'created_by' => $kepalaTU->id,
        ]);

        echo "✅ Surat Keluar created: {$suratKeluar->nomor_surat}\n";

        // 4. ARSIP DOKUMEN DUMMY
        $arsipDokumen = ArsipDokumen::create([
            'kode_arsip' => 'ARS-2025-0001',
            'judul' => 'Laporan Pertanggungjawaban Keuangan Semester Ganjil 2024/2025',
            'deskripsi' => 'Dokumen laporan pertanggungjawaban keuangan sekolah periode Juli - Desember 2024, mencakup:
- Realisasi APBS
- Laporan penggunaan dana BOS
- Laporan keuangan lainnya
- Lampiran bukti pengeluaran',
            'kategori_id' => $kategoriKeu->id,
            'jenis_dokumen' => 'laporan',
            'tanggal_dokumen' => now()->subMonth(),
            'nomor_dokumen' => 'LPJ-KEU/001/XII/2024',
            'tingkat_keamanan' => 'terbatas',
            'tahun_arsip' => 2025,
            'lokasi_fisik' => 'Lemari Arsip Keuangan, Rak 2, Box A1',
            'tags' => 'keuangan,laporan,semester ganjil,2024/2025,pertanggungjawaban',
            'created_by' => $staff2->id,
        ]);

        echo "✅ Arsip Dokumen created: {$arsipDokumen->kode_arsip}\n";

        // Summary
        echo "\n";
        echo "════════════════════════════════════════════════════════\n";
        echo "✨ DATA DUMMY BERHASIL DIBUAT!\n";
        echo "════════════════════════════════════════════════════════\n";
        echo "📥 Surat Masuk    : {$suratMasuk->nomor_agenda}\n";
        echo "   Perihal        : {$suratMasuk->perihal}\n";
        echo "   Status         : {$suratMasuk->status}\n";
        echo "\n";
        echo "📋 Disposisi      : Dari {$disposisi->dariUser->name} ke {$disposisi->kepada->name}\n";
        echo "   Sifat          : {$disposisi->sifat}\n";
        echo "   Status         : {$disposisi->status}\n";
        echo "\n";
        echo "📤 Surat Keluar   : {$suratKeluar->nomor_surat}\n";
        echo "   Perihal        : {$suratKeluar->perihal}\n";
        echo "   Status         : {$suratKeluar->status}\n";
        echo "\n";
        echo "📦 Arsip Dokumen  : {$arsipDokumen->kode_arsip}\n";
        echo "   Judul          : {$arsipDokumen->judul}\n";
        echo "   Lokasi Fisik   : {$arsipDokumen->lokasi_fisik}\n";
        echo "════════════════════════════════════════════════════════\n";
        echo "\n";
        echo "🔐 LOGIN INFO:\n";
        echo "   Email    : admin@smkypi2.sch.id\n";
        echo "   Password : password\n";
        echo "\n";
        echo "🌐 URL Admin: http://localhost:8000/admin\n";
        echo "════════════════════════════════════════════════════════\n";
    }
}
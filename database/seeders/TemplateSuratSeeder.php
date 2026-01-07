<?php

namespace Database\Seeders;

use App\Models\KategoriArsip;
use App\Models\TemplateSurat;
use App\Models\User;
use Illuminate\Database\Seeder;

class TemplateSuratSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        
        $templates = [
            [
                'nama_template' => 'Surat Keputusan',
                'kode_template' => 'SK',
                'jenis' => 'surat_keluar',
                'kategori_id' => KategoriArsip::where('kode', 'ADM')->first()->id,
                'deskripsi' => 'Template untuk Surat Keputusan',
                'format_nomor' => '{nomor}/SK/{instansi}/{bulan}/{tahun}',
                'nomor_terakhir' => 0,
                'is_active' => true,
                'created_by' => $admin->id,
            ],
            [
                'nama_template' => 'Surat Undangan',
                'kode_template' => 'UND',
                'jenis' => 'surat_keluar',
                'kategori_id' => KategoriArsip::where('kode', 'ADM')->first()->id,
                'deskripsi' => 'Template untuk Surat Undangan',
                'format_nomor' => '{nomor}/UND/{instansi}/{bulan}/{tahun}',
                'nomor_terakhir' => 0,
                'is_active' => true,
                'created_by' => $admin->id,
            ],
            [
                'nama_template' => 'Surat Edaran',
                'kode_template' => 'SE',
                'jenis' => 'surat_keluar',
                'kategori_id' => KategoriArsip::where('kode', 'ADM')->first()->id,
                'deskripsi' => 'Template untuk Surat Edaran',
                'format_nomor' => '{nomor}/SE/{instansi}/{bulan}/{tahun}',
                'nomor_terakhir' => 0,
                'is_active' => true,
                'created_by' => $admin->id,
            ],
            [
                'nama_template' => 'Surat Tugas',
                'kode_template' => 'ST',
                'jenis' => 'surat_keluar',
                'kategori_id' => KategoriArsip::where('kode', 'KEP')->first()->id,
                'deskripsi' => 'Template untuk Surat Tugas',
                'format_nomor' => '{nomor}/ST/{instansi}/{bulan}/{tahun}',
                'nomor_terakhir' => 0,
                'is_active' => true,
                'created_by' => $admin->id,
            ],
            [
                'nama_template' => 'Surat Keterangan',
                'kode_template' => 'SKET',
                'jenis' => 'surat_keluar',
                'kategori_id' => KategoriArsip::where('kode', 'ADM')->first()->id,
                'deskripsi' => 'Template untuk Surat Keterangan',
                'format_nomor' => '{nomor}/SKET/{instansi}/{bulan}/{tahun}',
                'nomor_terakhir' => 0,
                'is_active' => true,
                'created_by' => $admin->id,
            ],
            [
                'nama_template' => 'Surat Permohonan',
                'kode_template' => 'PERMOHONAN',
                'jenis' => 'surat_keluar',
                'kategori_id' => KategoriArsip::where('kode', 'ADM')->first()->id,
                'deskripsi' => 'Template untuk Surat Permohonan',
                'format_nomor' => '{nomor}/PERMOHONAN/{instansi}/{bulan}/{tahun}',
                'nomor_terakhir' => 0,
                'is_active' => true,
                'created_by' => $admin->id,
            ],
            [
                'nama_template' => 'Nota Dinas',
                'kode_template' => 'ND',
                'jenis' => 'surat_keluar',
                'kategori_id' => KategoriArsip::where('kode', 'ADM')->first()->id,
                'deskripsi' => 'Template untuk Nota Dinas',
                'format_nomor' => '{nomor}/ND/{instansi}/{bulan}/{tahun}',
                'nomor_terakhir' => 0,
                'is_active' => true,
                'created_by' => $admin->id,
            ],
        ];

        foreach ($templates as $template) {
            TemplateSurat::create($template);
        }
    }
}
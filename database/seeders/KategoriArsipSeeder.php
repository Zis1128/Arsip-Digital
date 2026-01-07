<?php

namespace Database\Seeders;

use App\Models\KategoriArsip;
use Illuminate\Database\Seeder;

class KategoriArsipSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'kode' => 'ADM',
                'nama' => 'Administrasi Umum',
                'deskripsi' => 'Surat dan dokumen administrasi umum',
                'icon' => 'heroicon-o-document-text',
                'color' => '#3b82f6',
            ],
            [
                'kode' => 'KEU',
                'nama' => 'Keuangan',
                'deskripsi' => 'Dokumen terkait keuangan dan pembayaran',
                'icon' => 'heroicon-o-banknotes',
                'color' => '#10b981',
            ],
            [
                'kode' => 'AKD',
                'nama' => 'Akademik',
                'deskripsi' => 'Dokumen akademik dan pembelajaran',
                'icon' => 'heroicon-o-academic-cap',
                'color' => '#f59e0b',
            ],
            [
                'kode' => 'KEP',
                'nama' => 'Kepegawaian',
                'deskripsi' => 'Surat dan dokumen kepegawaian',
                'icon' => 'heroicon-o-user-group',
                'color' => '#8b5cf6',
            ],
            [
                'kode' => 'SAR',
                'nama' => 'Sarana Prasarana',
                'deskripsi' => 'Dokumen sarana dan prasarana sekolah',
                'icon' => 'heroicon-o-building-office',
                'color' => '#06b6d4',
            ],
            [
                'kode' => 'HUM',
                'nama' => 'Humas & Kerjasama',
                'deskripsi' => 'Dokumen hubungan masyarakat dan kerjasama',
                'icon' => 'heroicon-o-megaphone',
                'color' => '#ec4899',
            ],
            [
                'kode' => 'KES',
                'nama' => 'Kesiswaan',
                'deskripsi' => 'Dokumen terkait kesiswaan',
                'icon' => 'heroicon-o-users',
                'color' => '#14b8a6',
            ],
            [
                'kode' => 'LAP',
                'nama' => 'Laporan',
                'deskripsi' => 'Laporan periodik dan insidental',
                'icon' => 'heroicon-o-clipboard-document-list',
                'color' => '#f97316',
            ],
        ];

        foreach ($categories as $category) {
            KategoriArsip::create($category);
        }
    }
}
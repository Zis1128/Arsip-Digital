<?php

namespace Database\Seeders;

use App\Models\EmailSetting;
use Illuminate\Database\Seeder;

class EmailSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'nama_pengaturan' => 'Email Kepala TU',
                'kode' => 'kepala_tu',
                'deskripsi' => 'Email untuk notifikasi Kepala Tata Usaha',
                'email_tujuan' => [
                    'kepalatu@smkypi2.sch.id',
                ],
                'jenis_notifikasi' => 'semua',
                'is_active' => true,
            ],
            [
                'nama_pengaturan' => 'Email Staff Administrasi',
                'kode' => 'staff_administrasi',
                'deskripsi' => 'Email untuk notifikasi Staff Administrasi Umum',
                'email_tujuan' => [
                    'staff1@smkypi2.sch.id',
                ],
                'jenis_notifikasi' => 'semua',
                'is_active' => true,
            ],
            [
                'nama_pengaturan' => 'Email Staff Keuangan',
                'kode' => 'staff_keuangan',
                'deskripsi' => 'Email untuk notifikasi Staff Keuangan',
                'email_tujuan' => [
                    'staff2@smkypi2.sch.id',
                ],
                'jenis_notifikasi' => 'semua',
                'is_active' => true,
            ],
            [
                'nama_pengaturan' => 'Email Admin',
                'kode' => 'admin',
                'deskripsi' => 'Email untuk notifikasi Administrator',
                'email_tujuan' => [
                    'admin@smkypi2.sch.id',
                ],
                'jenis_notifikasi' => 'semua',
                'is_active' => true,
            ],
            [
                'nama_pengaturan' => 'Email CC Surat Masuk',
                'kode' => 'cc_surat_masuk',
                'deskripsi' => 'Email tambahan yang akan menerima copy notifikasi surat masuk',
                'email_tujuan' => [
                    'kepalatu@smkypi2.sch.id',
                ],
                'jenis_notifikasi' => 'surat_masuk',
                'is_active' => false, // Default off
            ],
            [
                'nama_pengaturan' => 'Email CC Disposisi Penting',
                'kode' => 'cc_disposisi_penting',
                'deskripsi' => 'Email yang akan menerima copy untuk disposisi dengan sifat penting/segera',
                'email_tujuan' => [
                    'kepalatu@smkypi2.sch.id',
                ],
                'jenis_notifikasi' => 'disposisi',
                'is_active' => false, // Default off
            ],
        ];

        foreach ($settings as $setting) {
            EmailSetting::create($setting);
        }
    }
}
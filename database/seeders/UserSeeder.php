<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@smkypi2.sch.id',
            'password' => Hash::make('password'),
            'nip' => '198001012006041001',
            'phone' => '081234567890',
            'position' => 'Administrator Sistem',
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Kepala TU
        User::create([
            'name' => 'Kepala Tata Usaha',
            'email' => 'kepalatu@smkypi2.sch.id',
            'password' => Hash::make('password'),
            'nip' => '198105152007042002',
            'phone' => '081234567891',
            'position' => 'Kepala Tata Usaha',
            'role' => 'kepala_tu',
            'is_active' => true,
        ]);

        // Staff TU 1
        User::create([
            'name' => 'Staff Administrasi 1',
            'email' => 'staff1@smkypi2.sch.id',
            'password' => Hash::make('password'),
            'nip' => '199003202015032001',
            'phone' => '081234567892',
            'position' => 'Staff Administrasi Umum',
            'role' => 'staff_tu',
            'is_active' => true,
        ]);

        // Staff TU 2
        User::create([
            'name' => 'Staff Administrasi 2',
            'email' => 'staff2@smkypi2.sch.id',
            'password' => Hash::make('password'),
            'nip' => '199206102016042002',
            'phone' => '081234567893',
            'position' => 'Staff Keuangan',
            'role' => 'staff_tu',
            'is_active' => true,
        ]);

        // Viewer
        User::create([
            'name' => 'Viewer',
            'email' => 'viewer@smkypi2.sch.id',
            'password' => Hash::make('password'),
            'nip' => null,
            'phone' => '081234567894',
            'position' => 'Viewer',
            'role' => 'viewer',
            'is_active' => true,
        ]);
    }
}
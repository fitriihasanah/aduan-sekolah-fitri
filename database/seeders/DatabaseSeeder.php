<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'nama' => 'Admin Sekolah',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Siswa
        User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@siswa.com',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'nis' => '2024001',
            'kelas' => 'XII RPL 1',
        ]);

        // Kategori
        $kategori = [
            ['nama_kategori' => 'Fasilitas Kelas', 'deskripsi' => 'Pengaduan terkait fasilitas di dalam kelas'],
            ['nama_kategori' => 'Toilet', 'deskripsi' => 'Pengaduan terkait toilet sekolah'],
            ['nama_kategori' => 'Laboratorium', 'deskripsi' => 'Pengaduan terkait laboratorium'],
            ['nama_kategori' => 'Lapangan', 'deskripsi' => 'Pengaduan terkait lapangan olahraga'],
            ['nama_kategori' => 'Perpustakaan', 'deskripsi' => 'Pengaduan terkait perpustakaan'],
            ['nama_kategori' => 'Lainnya', 'deskripsi' => 'Pengaduan lainnya'],
        ];

        foreach ($kategori as $k) {
            Kategori::create($k);
        }
    }
}
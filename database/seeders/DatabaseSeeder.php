<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DataCetak;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun Admin
        $admin = User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@lab.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // Buat akun Operator
        $op = User::create([
            'name'     => 'Budi Operator',
            'email'    => 'operator@lab.com',
            'password' => Hash::make('operator123'),
            'role'     => 'operator',
        ]);

        // Data cetak contoh
        $contoh = [
            ['nama_dokumen' => 'Poster Event UMKM',    'jenis_cetak' => 'poster',  'ukuran_kertas' => 'A3',  'mode_warna' => 'warna',       'jumlah_lembar' => 5,  'status' => 'selesai'],
            ['nama_dokumen' => 'Laporan Praktikum ', 'jenis_cetak' => 'dokumen', 'ukuran_kertas' => 'A4',  'mode_warna' => 'hitam_putih', 'jumlah_lembar' => 20, 'status' => 'selesai'],
            ['nama_dokumen' => 'Banner Lomba Desain',     'jenis_cetak' => 'banner',  'ukuran_kertas' => 'A2',  'mode_warna' => 'warna',       'jumlah_lembar' => 1,  'status' => 'proses'],
            ['nama_dokumen' => 'Formulir Pendaftaran',    'jenis_cetak' => 'dokumen', 'ukuran_kertas' => 'A4',  'mode_warna' => 'hitam_putih', 'jumlah_lembar' => 50, 'status' => 'antrian'],
            ['nama_dokumen' => 'Foto Portofolio Mahasiswa',   'jenis_cetak' => 'foto',    'ukuran_kertas' => '10R', 'mode_warna' => 'warna',       'jumlah_lembar' => 10, 'status' => 'selesai'],
        ];

        foreach ($contoh as $i => $item) {
            DataCetak::create(array_merge($item, [
                'user_id'          => $op->id,
                'kode_cetak'       => 'CTK-' . date('Y') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'nama_pemohon'     => 'Siswa ' . ($i + 1),
                'jumlah_eksemplar' => 1,
                'tanggal_cetak'    => now()->subDays(rand(0, 7))->toDateString(),
            ]));
        }
    }
}
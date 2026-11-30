<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $prodi = [];
        foreach (['Teknik Informatika', 'Sistem Informasi', 'Hukum', 'Sastra Inggris', 'Manajemen'] as $nama) {
            $prodi[$nama] = ProgramStudi::create(['nama' => $nama]);
        }

        User::create([
            'name' => 'Admin EMS',
            'email' => 'admin@ems.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Mahasiswa Demo',
            'nim' => '20250001',
            'email' => 'mahasiswa@ems.test',
            'password' => 'password',
            'role' => 'mahasiswa',
            'program_studi_id' => $prodi['Sistem Informasi']->id,
        ]);

        $syarat = "1. Bersedia mengikuti aturan dan ketentuan selama pelaksanaan event.\n2. Hadir sesuai model pelaksanaan yang dipilih.";

        $e1 = Event::create([
            'kode' => 'EVT-AIPE27',
            'nama' => 'AI-Powered Entrepreneurship: Turning Intelligence into Opportunity',
            'program_studi_id' => $prodi['Sistem Informasi']->id,
            'deskripsi' => 'Seminar nasional tentang pemanfaatan kecerdasan buatan untuk membangun peluang usaha baru. Peserta akan mendapatkan wawasan praktis dari narasumber akademisi dan praktisi.',
            'narasumber' => 'Narasumber Akademisi & Praktisi (data contoh)',
            'venue' => 'Universitas Pamulang Kampus Viktor',
            'alamat_venue' => 'Jl. Surya Kencana No.1 Pamulang',
            'ketentuan_venue' => 'Peserta offline wajib membawa kartu identitas dan bukti pendaftaran.',
            'tanggal_mulai' => '2027-01-07',
            'tanggal_selesai' => '2027-01-07',
            'batas_daftar' => '2026-12-19',
            'batas_bayar' => '2026-12-19',
            'kuota' => 4000,
            'status' => 'publish',
        ]);
        $e1->tickets()->createMany([
            ['kategori' => 'Online', 'harga' => 50000],
            ['kategori' => 'Offline', 'harga' => 75000],
            ['kategori' => 'Pemakalah', 'harga' => 0],
        ]);

        $e2 = Event::create([
            'kode' => 'EVT-ENGSCORE11',
            'nama' => 'EnglishScore Training and Test Batch 11',
            'program_studi_id' => $prodi['Sastra Inggris']->id,
            'deskripsi' => 'Pelatihan dan tes kemampuan bahasa Inggris (data contoh).',
            'narasumber' => 'Tim Pengajar Sastra Inggris (data contoh)',
            'venue' => 'Universitas Pamulang Kampus Viktor',
            'alamat_venue' => 'Jl. Surya Kencana No.1 Pamulang',
            'ketentuan_venue' => $syarat,
            'tanggal_mulai' => '2027-01-14',
            'tanggal_selesai' => '2027-01-14',
            'batas_daftar' => '2027-01-07',
            'batas_bayar' => '2027-01-09',
            'kuota' => 200,
            'status' => 'publish',
        ]);
        $e2->tickets()->createMany([
            ['kategori' => 'Online', 'harga' => 100000],
            ['kategori' => 'Offline', 'harga' => 150000],
        ]);

        $e3 = Event::create([
            'kode' => 'EVT-HOLIDAY5',
            'nama' => 'Unpam English Courses on Holiday Batch 5',
            'program_studi_id' => $prodi['Sastra Inggris']->id,
            'deskripsi' => 'Kursus bahasa Inggris selama masa liburan untuk mahasiswa dan umum (data contoh).',
            'narasumber' => 'Instruktur Bahasa Inggris (data contoh)',
            'venue' => 'Universitas Pamulang Kampus Viktor',
            'alamat_venue' => 'Jl. Surya Kencana No.1 Pamulang',
            'ketentuan_venue' => null,
            'tanggal_mulai' => '2027-02-02',
            'tanggal_selesai' => '2027-02-13',
            'batas_daftar' => '2027-01-25',
            'batas_bayar' => '2027-01-28',
            'kuota' => 100,
            'status' => 'publish',
        ]);
        $e3->tickets()->create(['kategori' => 'Offline', 'harga' => 250000]);
    }
}

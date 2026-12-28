<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Program;
use App\Models\Training;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@akpernusantara.ac.id'],
            [
                'name' => 'Admin Akademik',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@akpernusantara.ac.id'],
            [
                'name' => 'Editor Konten',
                'password' => Hash::make('password123'),
                'role' => 'editor',
            ]
        );

        $trainings = [
            [
                'title' => 'Pelatihan Bantuan Hidup Dasar (BHD)',
                'category' => 'Pelatihan',
                'status' => 'Buka',
                'schedule_date' => '12–14 Januari 2027',
                'location' => 'Lab Keperawatan Dasar',
                'quota' => 8,
                'summary' => 'Pelatihan resusitasi jantung paru dan penanganan henti napas.',
                'description' => 'Sesi praktik intensif untuk mahasiswa dan perawat klinis.',
            ],
            [
                'title' => 'Sertifikasi Perawat Luka Klinis',
                'category' => 'Sertifikasi',
                'status' => 'Buka',
                'schedule_date' => '25–27 Januari 2027',
                'location' => 'Auditorium Akper Nusantara',
                'quota' => 4,
                'summary' => 'Uji kompetensi manajemen luka akut dan kronis.',
                'description' => 'Mencakup asesmen balutan modern, pencegahan infeksi, dan evaluasi.',
            ],
            [
                'title' => 'Pelatihan Keselamatan Pasien & PPI',
                'category' => 'Pelatihan',
                'status' => 'Tutup',
                'schedule_date' => '05 Desember 2026',
                'location' => 'Ruang Seminar A',
                'quota' => 0,
                'summary' => 'Pencegahan dan pengendalian infeksi di fasilitas layanan kesehatan.',
                'description' => 'Pendaftaran angkatan ini sudah ditutup.',
            ],
        ];

        foreach ($trainings as $item) {
            $slug = Str::slug($item['title']);
            Training::updateOrCreate(
                ['slug' => $slug],
                array_merge($item, [
                    'user_id' => $admin->id,
                    'slug' => $slug,
                ])
            );
        }

        Post::updateOrCreate(
            ['slug' => 'pembukaan-gelombang-pelatihan-klinis-2027'],
            [
                'user_id' => $editor->id,
                'title' => 'Pembukaan Gelombang Pelatihan Klinis 2027',
                'excerpt' => 'Pendaftaran pelatihan dan sertifikasi semester genap resmi dibuka.',
                'body' => 'Akademi Keperawatan Nusantara membuka pendaftaran program BHD dan sertifikasi luka klinis.',
                'published_at' => now(),
            ]
        );

        Announcement::updateOrCreate(
            ['slug' => 'jadwal-verifikasi-berkas-peserta'],
            [
                'title' => 'Jadwal Verifikasi Berkas Peserta',
                'content' => 'Unggah STR/KTM paling lambat H-3 sebelum pelaksanaan.',
                'is_pinned' => true,
                'published_at' => now(),
            ]
        );

        Program::updateOrCreate(
            ['slug' => 'd3-keperawatan'],
            [
                'name' => 'D3 Keperawatan',
                'degree' => 'Diploma III',
                'description' => 'Program vokasi keperawatan dengan fokus praktik klinik rumah sakit dan komunitas.',
            ]
        );

        Facility::updateOrCreate(
            ['slug' => 'laboratorium-keperawatan-dasar'],
            [
                'name' => 'Laboratorium Keperawatan Dasar',
                'location' => 'Gedung Utama Lt. 2',
                'description' => 'Dilengkapi manekin simulasi tindakan keperawatan dan alat vital sign.',
            ]
        );
    }
}
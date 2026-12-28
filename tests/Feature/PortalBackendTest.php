<?php

namespace Tests\Feature;

use App\Models\Training;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalBackendTest extends TestCase
{
    use RefreshDatabase;

    public function test_publik_dapat_mengakses_beranda_dan_daftar_pelatihan(): void
    {
        Training::create([
            'title' => 'Pelatihan BHD Dasar',
            'slug' => 'pelatihan-bhd-dasar',
            'category' => 'Pelatihan',
            'status' => 'Buka',
            'schedule_date' => '12-14 Januari 2027',
            'location' => 'Lab Keperawatan',
            'quota' => 10,
        ]);

        $this->get('/')->assertOk();
        $this->get('/pelatihan')->assertOk()->assertSee('Pelatihan BHD Dasar');
    }

    public function test_editor_ditolak_403_saat_mengakses_manajemen_pengguna(): void
    {
        $editor = User::factory()->create([
            'role' => 'editor',
        ]);

        $this->actingAs($editor)
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_admin_dapat_membuat_jadwal_pelatihan_baru(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post('/admin/trainings', [
            'title' => 'Sertifikasi Perawat Luka Klinis',
            'category' => 'Sertifikasi',
            'status' => 'Buka',
            'schedule_date' => '25-27 Januari 2027',
            'location' => 'Auditorium Akper',
            'quota' => 15,
            'poster' => UploadedFile::fake()->image('poster-luka.jpg'),
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('trainings', [
            'title' => 'Sertifikasi Perawat Luka Klinis',
            'slug' => 'sertifikasi-perawat-luka-klinis',
            'category' => 'Sertifikasi',
            'status' => 'Buka',
        ]);
    }

    public function test_validasi_gagal_saat_data_pelatihan_kosong(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post('/admin/trainings', [])
            ->assertSessionHasErrors(['title', 'category', 'status', 'schedule_date', 'location']);
    }

    public function test_pengunjung_dapat_membuka_detail_pelatihan_berdasarkan_slug(): void
    {
        $training = Training::create([
            'title' => 'Pelatihan Keselamatan Pasien',
            'slug' => 'pelatihan-keselamatan-pasien',
            'category' => 'Pelatihan',
            'status' => 'Buka',
            'schedule_date' => '05 Februari 2027',
            'location' => 'Ruang Seminar A',
            'quota' => 20,
        ]);

        $this->get('/pelatihan/' . $training->slug)
            ->assertOk()
            ->assertSee('Pelatihan Keselamatan Pasien');
    }
}
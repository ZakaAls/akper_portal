# PRD — Portal Akademk Keperawatan

## 1. Profil Institusi
- **Nama Kampus:** Akademi Keperawatan Nusantara
- **Visi:** Menjadi institusi pendidikan vokasi keperawatan yang unggul dan adaptif terhadap layanan kesehatan digital.
- **Misi:** Menyelenggarakan pendidikan vokasi keperawatan berbasis bukti klinis, Mengembangkan riset terapan dan pengabdian masyarakat di bidang keperawatan, Memperkuat tata kelola   dan layanan informasi digital kampus.
- **Tujuan Portal:** Menyediakan kanal informasi publik yang cepat, terstruktur, dan terkelola berbasis peran untuk calon mahasiswa, civitas, dan mitra.

## 2. Aktor & Hak Akses
- **Pengunjung (Publik):** Melihat seluruh halaman publik, daftar/detail berita, pengumuman, program studi, fasilitas, serta jadwal dan detail pelatihan/sertifikasi.
- **Editor:** Mengelola konten `berita`, `pengumuman`, `program_studi`, `fasilitas`, dan `pelatihan`. Tidak memiliki akses ke manajemen `pengguna` maupun pengaturan situs.
- **Admin:** Seluruh hak akses Editor ditambah manajemen `pengguna` (pengaturan `peran_pengguna`: `admin` atau `editor`) dan pengaturan situs.

## 3. Fitur Publik
- Hero section & CTA informasi pendaftaran/pelatihan
- Sambutan direktur
- Berita terbaru & pengumuman resmi
- Visi dan misi institusi
- Daftar program studi & akreditasi
- Fasilitas kampus
- Jadwal pelatihan & sertifikasi (termasuk status kuota/ketersediaan)
- Footer (kontak, tautan navigasi, informasi hak cipta)

## 4. Rancangan Database (Berbasis ERD)
Rancangan mengacu langsung pada ERD bahasa Indonesia dengan relasi kepemilikan dari `pengguna` (`mengelola_berita`, `mengelola_pengumuman`, `mengelola_prodi`, `mengelola_fasilitas`, `mengelola_pelatihan`):

- `pengguna`: `id_pengguna` (PK, integer), `nama_pengguna` (varchar 100), `email_pengguna` (varchar 100, unique), `kata_sandi` (varchar 100 di ERD; disarankan 255 saat migrasi), `peran_pengguna` (varchar 20: `admin` | `editor`)
- `berita`: `id_berita` (PK, integer), `judul_berita` (varchar 200), `slug_berita` (varchar 200, unique), `ringkasan_berita` (varchar 255), `isi_berita` (varchar 255 di ERD; disarankan `text` saat migrasi), `gambar_berita` (varchar 255), `tanggal_terbit_berita` (datetime), `id_pengguna` (FK -> `pengguna.id_pengguna`)
- `pengumuman`: `id_pengumuman` (PK, integer), `judul_pengumuman` (varchar 200), `slug_pengumuman` (varchar 200, unique), `isi_pengumuman` (varchar 255 di ERD; disarankan `text` saat migrasi), `tanggal_terbit_pengumuman` (datetime), `id_pengguna` (FK -> `pengguna.id_pengguna`)
- `program_studi`: `id_prodi` (PK, integer), `nama_prodi` (varchar 150), `slug_prodi` (varchar 150, unique), `jenjang_prodi` (varchar 50), `akreditasi_prodi` (varchar 20), `deskripsi_prodi` (varchar 255 di ERD; disarankan `text` saat migrasi), `id_pengguna` (FK -> `pengguna.id_pengguna`)
- `fasilitas`: `id_fasilitas` (PK, integer), `nama_fasilitas` (varchar 150), `slug_fasilitas` (varchar 150, unique), `deskripsi_fasilitas` (varchar 255 di ERD; disarankan `text` saat migrasi), `foto_fasilitas` (varchar 255), `id_pengguna` (FK -> `pengguna.id_pengguna`)
- `pelatihan`: `id_pelatihan` (PK, integer), `judul_pelatihan` (varchar 200), `slug_pelatihan` (varchar 200, unique), `kategori_pelatihan` (varchar 50: `pelatihan` | `sertifikasi`), `instruktur_pelatihan` (varchar 100), `lokasi_pelatihan` (varchar 150), `tanggal_mulai` (date), `tanggal_selesai` (date), `kuota_peserta` (integer), `status_pelatihan` (varchar 20: `buka` | `tutup` | `selesai`), `deskripsi_pelatihan` (varchar 255 di ERD; disarankan `text` saat migrasi), `poster_pelatihan` (varchar 255), `id_pengguna` (FK -> `pengguna.id_pengguna`)

Catatan pemetaan Laravel 13: gunakan nama tabel di atas via properti `$table` dan primary key `$primaryKey` pada Eloquent Model (atau sesuaikan guard/auth kolom `email_pengguna` dan `kata_sandi`), serta tambahkan `timestamps` dan aturan `onDelete` pada foreign key saat migrasi.

## 5. Non-Fungsional & Portabilitas
- **Stack:** Laravel 13, Blade, Tailwind CSS, Alpine.js.
- **Kompatibilitas DB:** Harus lolos migrasi dan query di MySQL (lokal) maupun PostgreSQL (Supabase). Hindari raw SQL spesifik MySQL; gunakan Schema Builder, Query Builder, dan Eloquent standar Laravel.

## 6. Kriteria Selesai (Definition of Done)
- [ ] `php artisan migrate:fresh` berhasil tanpa error di MySQL dan PostgreSQL
- [ ] `php artisan db:seed` menghasilkan data awal yang valid dan idempoten
- [ ] Tata letak responsif dan bebas overflow horizontal pada viewport `360px` dan `1366px`
- [ ] Middleware/Policy RBAC memblokir Editor dari rute `pengguna` dan pengaturan situs
- [ ] Minimal 5 feature test lulus (`php artisan test`)

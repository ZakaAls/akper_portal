# Screen & Layout Specifications — Akademi Keperawatan Nusantara

Exported from Stitch project **[Akademi Keperawatan Web Portal](https://stitch.google.com/projects/1322385157433541847)** (`projects/1322385157433541847`, `DESIGN_V2`).

## Global Layout & Responsive Contract

- **Targets:** Mobile (`360px`) without horizontal overflow, Desktop (`1366px`)
- **Container:** Fluid grid with `16px` horizontal padding (`px-gutter-md`) on mobile; `max-w-7xl` (`1280px`) centered with `32px` padding (`lg:px-gutter-xl`) on desktop
- **Header (public pages):** Sticky (`sticky top-0 z-30`), height `80px` (`h-20`), white surface with bottom `outline-variant` (`#E2E8F0`) border, brand mark on left, single-row non-wrapping right-aligned nav + `Masuk Portal` primary CTA on `lg:`, collapsible `#mobile-nav-panel` below `lg:`
- **Icons:** Material Symbols Outlined (variable font) + inline SVG logo mark
- **Fonts:** Red Hat Display (`600;700`), Instrument Sans (`400;600`), Source Code Pro (`500`)
- **Styling baseline:** Tailwind CSS config in [`tailwind.config.js`](./tailwind.config.js)

## Canvas Geometry

| Canvas Node ID | Title | Type | Position (x, y) | Size (w × h) | File |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `node_4811106706441856295` | Akademi Keperawatan Nusantara - Design System | `DESIGN_SYSTEM` | `(0, 0)` | `960 × 1440` | [`DESIGN.md`](./DESIGN.md) |
| `node_1259280811673596104` | Beranda Portal — Akademi Keperawatan Nusantara | `SCREEN` (`DESKTOP`) | `(1060, 0)` | `1366 × 3877` | [`screens/beranda-portal/BerandaPortal.html`](./screens/beranda-portal/BerandaPortal.html) |
| `node_14100527594300757167` | Daftar & Detail Berita — Akademi Keperawatan Nusantara | `SCREEN` (`DESKTOP`) | `(2526, 0)` | `1366 × 1539` | [`screens/daftar-detail-berita/DaftarDetailBerita.html`](./screens/daftar-detail-berita/DaftarDetailBerita.html) |
| `node_7132533162539514233` | Daftar & Detail Pelatihan & Sertifikasi — Akademi Keperawatan Nusantara | `SCREEN` (`DESKTOP`) | `(1060, 4080)` | `1366 × 1024` | [`screens/daftar-detail-pelatihan/DaftarDetailPelatihan.html`](./screens/daftar-detail-pelatihan/DaftarDetailPelatihan.html) |
| `node_11864281055044448204` | Dashboard Admin — Akademi Keperawatan Nusantara | `SCREEN` (`DESKTOP`) | `(2526, 4080)` | `1366 × 1024` | [`screens/dashboard-admin/DashboardAdmin.html`](./screens/dashboard-admin/DashboardAdmin.html) |

---

## Screen 1: Beranda Portal

- **File:** [`screens/beranda-portal/BerandaPortal.html`](./screens/beranda-portal/BerandaPortal.html) (`57,185` bytes)
- **Canvas Size:** `1366 × 3877`
- **Page Title:** `Beranda Portal — Akademi Keperawatan Nusantara`
- **Images Used:**
  - `images/hero_nursing_campus.jpg` (`1376×768`)
  - `images/director_portrait.jpg` (`896×1200`)
  - `images/lab_simulation.jpg` (`1376×768`)
  - `images/news_capping_day.jpg` (`1376×768`)
  - `images/news_community_health.jpg` (`1376×768`)

### Landmarks & Sections

1. **Sticky Header (`<header>`):** Logo mark (`Akademi Keperawatan Nusantara`), desktop nav (`Beranda`, `Profil`, `Program Studi`, `Fasilitas`, `Pelatihan`, `Berita`), primary button `Masuk Portal`, mobile drawer `nav#mobile-nav-panel`.
2. **Hero (`#beranda`):** Headline `Mencetak Perawat Profesional, Kompeten, dan Berempati`, dual CTA for training/certification schedule and registration info, campus hero photo.
3. **Sambutan Direktur & Visi Misi (`#sambutan`):** Two-column layout pairing director portrait + welcome message alongside an `<aside>` summarizing `Visi & Misi`.
4. **Program Studi & Fasilitas (`#program-studi`):** Section `Program Studi Terakreditasi` with 3 cards:
   - `D-III Keperawatan`
   - `D-IV Keperawatan`
   - `Pendidikan Profesi Ners`
   Followed by `Fasilitas Laboratorium Keperawatan` showcase (`images/lab_simulation.jpg`).
5. **Jadwal Pelatihan & Sertifikasi (`#jadwal-pelatihan`):** 4 schedule cards with semantic status badges (`Buka`, `Tutup`, `Selesai`) and remaining quota (`tabular-nums`):
   - `Pelatihan Bantuan Hidup Dasar & Trauma (BTCLS)`
   - `Sertifikasi Perawatan Luka Modern (CWCCA)`
   - `Pelatihan Keperawatan ICU Dasar & Ventilator`
   - `Lokakarya Keselamatan Pasien & PPI Rumah Sakit`
6. **Berita & Pengumuman Resmi (`#berita`):** Consistent card grid covering:
   - `Pelantikan & Capping Day 142 Mahasiswa Angkatan XXIV`
   - `Pemeriksaan Kesehatan & Edukasi Hipertensi di Wilayah Binaan`
   - `Jadwal PMB Gelombang I Tahun Akademik 2027/2028`
   Links through to `../daftar-detail-berita/DaftarDetailBerita.html`.
7. **Footer (`#portal-akademik`):** Campus contact, address, quick links (`Tautan Cepat`), and copyright.

### Interactive Behavior (Prototype JS)
- Mobile navigation drawer toggle.

---

## Screen 2: Daftar & Detail Berita

- **File:** [`screens/daftar-detail-berita/DaftarDetailBerita.html`](./screens/daftar-detail-berita/DaftarDetailBerita.html) (`26,199` bytes)
- **Canvas Size:** `1366 × 1539`
- **Page Title:** `Daftar & Detail Berita — Akademi Keperawatan Nusantara`
- **Images Used:** `images/news_capping_day.jpg` (`1376×768`)

### Landmarks & Sections

1. **Header & Mobile Drawer:** Shared public navigation linking back to `BerandaPortal.html`, `DaftarDetailPelatihan.html`, `DaftarDetailBerita.html`, and `DashboardAdmin.html`.
2. **Header / Breadcrumb (`<nav aria-label="Breadcrumb">`):** Heading `Berita & Pengumuman Resmi`.
3. **Two-Column Master-Detail Layout:**
   - **List column:** Filter controls by category (`semua`, `berita`, `pengabdian`, `pengumuman`) + selectable cards showing publish date and summary:
     - `Pelantikan & Capping Day 142 Mahasiswa Angkatan XXIV`
     - `Pemeriksaan Kesehatan & Edukasi Hipertensi di Wilayah Binaan`
     - `Jadwal PMB Gelombang I Tahun Akademik 2027/2028`
     - `Pembekalan Uji Kompetensi Nasional Periode Awal 2027`
   - **Detail pane:** Full article view with hero photo, metadata (category, date), and body copy.
4. **Footer:** Standard campus footer.

### Interactive Behavior (Prototype JS)
- Category filter tabs (`data-category="semua|berita|pengabdian|pengumuman"`) and article switching in the detail pane.

---

## Screen 3: Daftar & Detail Pelatihan & Sertifikasi

- **File:** [`screens/daftar-detail-pelatihan/DaftarDetailPelatihan.html`](./screens/daftar-detail-pelatihan/DaftarDetailPelatihan.html) (`32,747` bytes)
- **Canvas Size:** `1366 × 1024`
- **Page Title:** `Daftar & Detail Pelatihan & Sertifikasi — Akademi Keperawatan Nusantara`
- **Images Used:** None (typographic/badge-driven clinical schedule layout)

### Landmarks & Sections

1. **Header & Mobile Drawer:** Shared public navigation linking to all screens.
2. **Header / Breadcrumb (`<nav aria-label="Breadcrumb">`):** Heading `Daftar & Detail Pelatihan & Sertifikasi`.
3. **Two-Column Master-Detail Layout:**
   - **Filter bar:**
     - Program type (`data-type="semua|pelatihan|sertifikasi"`)
     - Status (`data-status="semua|buka|tutup|selesai"`)
   - **Program list:**
     - `Pelatihan Bantuan Hidup Dasar & Trauma (BTCLS)`
     - `Sertifikasi Perawatan Luka Modern (CWCCA)`
     - `Pelatihan Keperawatan ICU Dasar & Ventilator`
     - `Lokakarya & Sertifikasi PPI Rumah Sakit`
   - **Detail pane:** Status badge, schedule date, instructor, location, remaining quota, `Materi Pokok & Kompetensi`, and action button.
4. **Footer:** Standard campus footer.

### Interactive Behavior (Prototype JS)
- Combined type + status filtering and dynamic detail pane switching.

---

## Screen 4: Dashboard Admin

- **File:** [`screens/dashboard-admin/DashboardAdmin.html`](./screens/dashboard-admin/DashboardAdmin.html) (`36,011` bytes)
- **Canvas Size:** `1366 × 1024`
- **Page Title:** `Dashboard Admin — Akademi Keperawatan Nusantara`
- **Images Used:** None

### Landmarks & Sections

1. **Sidebar (`aside#admin-sidebar`):** Desktop fixed sidebar with `nav[aria-label="Menu Dashboard Admin"]` + mobile drawer (`nav#admin-mobile-drawer`). Links back to `../beranda-portal/BerandaPortal.html`.
2. **Top Header (`<header>`):** Active view heading (default: `Manajemen Berita`) and mobile menu button.
3. **KPI Summary (`Ringkasan Data Portal`):** 4-column desktop / 2-column mobile grid (`grid-cols-2 lg:grid-cols-4 gap-gutter-md`):
   - `Berita Terbit`: `24`
   - `Pengumuman Aktif`: `6`
   - `Pelatihan Buka`: `2`
   - `Pengguna Terdaftar`: `12`
4. **Tabbed Management Panels (`.admin-panel`):**
   - `#panel-berita` (`data-panel="berita"`) — `Daftar Artikel Berita` (default active)
   - `#panel-pengumuman` (`data-panel="pengumuman"`) — `Manajemen Pengumuman Resmi`
   - `#panel-program_studi` (`data-panel="program_studi"`) — `Data Program Studi`
   - `#panel-fasilitas` (`data-panel="fasilitas"`) — `Fasilitas Laboratorium Keperawatan`
   - `#panel-pelatihan` (`data-panel="pelatihan"`) — `Jadwal Pelatihan & Sertifikasi`
   - `#panel-pengguna` (`data-panel="pengguna"`) — `Manajemen Pengguna & Hak Akses` (admin-only)
   - `#panel-pengaturan_situs` (`data-panel="pengaturan_situs"`) — `Pengaturan Situs & Identitas Portal` (admin-only)

### Interactive Behavior (Prototype JS)
- Sidebar/mobile drawer panel switching via `data-panel` attributes.

---

## Reusable Component Sticker Sheets (`components/`)

| File | Component IDs |
| :--- | :--- |
| [`components/badge.html`](./components/badge.html) | `badge-status-open`, `badge-status-closed`, `badge-status-done`, `badge-numeric` |
| [`components/button.html`](./components/button.html) | `button-primary`, `button-secondary`, `button-primary-disabled`, `button-icon`, `button-with-icon` |
| [`components/card.html`](./components/card.html) | `card-elevated`, `card-action`, `card-interactive` |
| [`components/typography.html`](./components/typography.html) | `typography-display`, `typography-headline`, `typography-body`, `typography-label` |

## Cross-Screen Navigation Map

- `BerandaPortal.html` → `DaftarDetailBerita.html`
- `DaftarDetailBerita.html` → `BerandaPortal.html` (incl. `#sambutan`, `#program-studi`, `#fasilitas`), `DaftarDetailPelatihan.html`, `DaftarDetailBerita.html`, `DashboardAdmin.html`
- `DaftarDetailPelatihan.html` → `BerandaPortal.html` (incl. `#sambutan`, `#program-studi`, `#fasilitas`), `DaftarDetailPelatihan.html`, `DaftarDetailBerita.html`, `DashboardAdmin.html`
- `DashboardAdmin.html` → `BerandaPortal.html`

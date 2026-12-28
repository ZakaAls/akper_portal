---
name: "Akademi Keperawatan Nusantara"
description: "Sistem desain cerah, bersih, dan profesional untuk portal resmi institusi pendidikan tinggi keperawatan."
---

## Overview

Sistem desain **Akademi Keperawatan Nusantara** dirancang untuk menghadirkan nuansa institusi pendidikan kesehatan yang tepercaya, tenang, bersih, dan modern. Antarmuka mengutamakan keterbacaan tinggi, hierarki informasi yang jelas, serta navigasi yang mudah diakses oleh calon mahasiswa, tenaga kesehatan peserta pelatihan, maupun civitas akademika di perangkat mobile maupun desktop.

Pendekatan visual memadukan gaya **Corporate / Modern** dengan ruang putih yang lega (**Minimalism**): latar putih murni menjaga kebersihan klinis, permukaan *soft slate* memisahkan kelompok konten secara halus, dan aksen teal serta biru medis menuntun perhatian pengguna ke tindakan utama.

## Colors

Palet warna berakar pada putih bersih (`#FFFFFF`) dan *soft slate* (`#F8FAFC` / `#F1F5F9`) sebagai dasar halaman dan kartu, dipadukan dengan teal medis (`#0F766E`) sebagai warna utama interaksi serta biru medis (`#0284C7`) sebagai aksen sekunder yang menenangkan.

- **Primary (`#0F766E`):** Teal medis untuk tombol CTA utama, indikator aktif, dan identitas institusi.
- **Biru Medis (`#0284C7`):** Aksen sekunder untuk ikon, tautan sorotan, dan penanda informasi akademik.
- **Surface & Soft Slate (`#FFFFFF`, `#F8FAFC`, `#F1F5F9`):** Lapisan permukaan bertingkat untuk memisahkan bagian halaman tanpa garis batas yang berat.
- **Status Pelatihan:** Warna semantik khusus untuk badge `Buka`, `Tutup`, dan `Selesai` agar kuota dan ketersediaan program terbaca sekilas.

```yaml
colors:
  teal-medis: "#0F766E"
  biru-medis: "#0284C7"
  soft-slate: "#F8FAFC"
  soft-slate-alt: "#F1F5F9"
  primary: "#0F766E"
  on-primary: "#FFFFFF"
  primary-container: "#E6F4F1"
  on-primary-container: "#003733"
  secondary: "#006398"
  on-secondary: "#FFFFFF"
  secondary-container: "#E7F2FF"
  on-secondary-container: "#003351"
  surface: "#FFFFFF"
  surface-container-low: "#F8FAFC"
  surface-container: "#F1F5F9"
  surface-container-high: "#E2E8F0"
  on-surface: "#0B1C30"
  on-surface-variant: "#38485D"
  outline: "#94A3B8"
  outline-variant: "#E2E8F0"
  status-open-bg: "#E6F4F1"
  status-open-text: "#00504A"
  status-closed-bg: "#FFEDEA"
  status-closed-text: "#93000A"
  status-done-bg: "#F1F5F9"
  status-done-text: "#38485D"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
```

## Typography

Tipografi menggunakan pasangan modern sans-serif **Red Hat Display** untuk judul yang tegas dan berwibawa, **Instrument Sans** untuk teks isi dan antarmuka yang sangat terbaca di layar kecil maupun besar, serta **Source Code Pro** untuk kode akreditasi, angka kuota, dan jadwal tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Red Hat Display"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Red Hat Display"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Red Hat Display"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Red Hat Display"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Red Hat Display"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fluid Grid** dengan margin samping `16px` pada mobile (`360px`) dan **Fixed-Max-Width Container** (`max-w-7xl` / `1280px`) dengan padding horizontal `32px` pada desktop (`1366px`). Skala jarak berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal antar bagian tetap konsisten dan lega.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 40px
  section-lg: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** (perbedaan warna latar antara `#FFFFFF`, `#F8FAFC`, dan `#F1F5F9`) serta **Low-Contrast Outlines** (`outline-variant` `#E2E8F0` sebesar `1px`) pada kartu dan tabel. Hindari bayangan tebal; gunakan bayangan sangat halus hanya pada header lengket atau kartu sorotan saat hover.

## Shapes

Sudut membulat yang lembut dan terukur mencerminkan keramahan layanan kesehatan sekaligus ketertiban akademik. Kartu menggunakan radius `12px`, tombol dan input `8px`, serta badge status berbentuk pil (`9999px`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat cepat, tenang, dan fungsional. Umpan balik hover tombol dan tautan berlangsung dalam `150ms` dengan kurva `ease-out`, sedangkan perpindahan panel atau menu mobile menggunakan durasi `250ms`. Tidak ada animasi dekoratif yang berulang terus-menerus.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada Bahasa:** Formal-hangat, informatif, dan lugas dalam Bahasa Indonesia baku yang ramah bagi calon mahasiswa dan praktisi keperawatan.
- **Kapitalisasi:** Gunakan *Title Case* untuk nama program studi, jabatan, dan menu navigasi; *Sentence case* untuk paragraf penjelasan, sambutan, dan deskripsi berita.
- **Label Aksi:** Gunakan frasa kata kerja yang jelas tujuannya, seperti `Masuk Portal`, `Lihat Jadwal Pelatihan`, `Info Pendaftaran`, dan `Daftar Sekarang`.
- **Format Angka & Tanggal:** Gunakan format tanggal Indonesia (`12 Januari 2027`) dan angka tabular untuk kuota peserta (`24 / 30 Kuota`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`

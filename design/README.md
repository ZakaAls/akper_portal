# Design Export — Akademi Keperawatan Web Portal

Complete export of Stitch project **[Akademi Keperawatan Web Portal](https://stitch.google.com/projects/1322385157433541847)** (`1322385157433541847`, `DESIGN_V2`).

No `.env` files were modified and no API keys or credentials are stored in this folder.

## Contents

### Design System & Specs
- [`DESIGN.md`](./DESIGN.md) — Canonical Stitch design system documentation (colors, typography, spacing, elevation, shapes, motion, voice & content, component index).
- [`tailwind.config.js`](./tailwind.config.js) — Tailwind CSS theme extension matching `DESIGN.md`.
- [`tokens.json`](./tokens.json) — Machine-readable design tokens extracted from `DESIGN.md` and `tailwind.config.js`.
- [`screens-spec.md`](./screens-spec.md) — Screen-by-screen layout specifications, landmarks, filters, admin panels, image usage, and cross-screen links.
- [`project-manifest.json`](./project-manifest.json) — Project metadata, canvas node geometry/coordinates, file inventory (sizes & ETags), and conversation history.

### Reusable Components (`components/`)
- [`components/badge.html`](./components/badge.html)
- [`components/button.html`](./components/button.html)
- [`components/card.html`](./components/card.html)
- [`components/typography.html`](./components/typography.html)

### Screens (`screens/`)
- [`screens/beranda-portal/BerandaPortal.html`](./screens/beranda-portal/BerandaPortal.html) — `1366 × 3877`
- [`screens/daftar-detail-berita/DaftarDetailBerita.html`](./screens/daftar-detail-berita/DaftarDetailBerita.html) — `1366 × 1539`
- [`screens/daftar-detail-pelatihan/DaftarDetailPelatihan.html`](./screens/daftar-detail-pelatihan/DaftarDetailPelatihan.html) — `1366 × 1024`
- [`screens/dashboard-admin/DashboardAdmin.html`](./screens/dashboard-admin/DashboardAdmin.html) — `1366 × 1024`

### Images (`images/`)
- [`images/hero_nursing_campus.jpg`](./images/hero_nursing_campus.jpg) (`1376×768`)
- [`images/director_portrait.jpg`](./images/director_portrait.jpg) (`896×1200`)
- [`images/lab_simulation.jpg`](./images/lab_simulation.jpg) (`1376×768`)
- [`images/news_capping_day.jpg`](./images/news_capping_day.jpg) (`1376×768`)
- [`images/news_community_health.jpg`](./images/news_community_health.jpg) (`1376×768`)

> All HTML screens already reference `../../tailwind.config.js` and `../../images/*.jpg` via relative paths matching this directory structure, so they can be opened directly in a browser (fonts & Tailwind CDN require internet access).

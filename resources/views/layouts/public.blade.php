<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda — Akademi Keperawatan Nusantara')</title>

    @php
        $aknHost = (string) ($_SERVER['HTTP_X_FORWARDED_HOST'] ?? '') . ' ' . (string) ($_SERVER['HTTP_HOST'] ?? '') . ' ' . request()->getHost();
    @endphp
    @if (str_contains($aknHost, 'vercel.app'))
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Display:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --akn-teal: #0F766E;
            --akn-teal-dark: #115E59;
            --akn-sky: #0284C7;
            --akn-bg: #F8FAFC;
            --akn-surface: #FFFFFF;
            --akn-border: #E2E8F0;
            --akn-text: #0F172A;
            --akn-muted: #475569;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            overflow-x: hidden;
            max-width: 100%;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Instrument Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--akn-bg);
            color: var(--akn-text);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, .font-display {
            font-family: 'Red Hat Display', 'Instrument Sans', system-ui, sans-serif;
        }

        .akn-container {
            width: 100%;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 16px;
            padding-right: 16px;
        }

        @media (min-width: 640px) {
            .akn-container {
                padding-left: 28px;
                padding-right: 28px;
            }
        }

        /* Header */
        .akn-header {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--akn-border);
        }

        .akn-header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding-top: 14px;
            padding-bottom: 14px;
        }

        .akn-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--akn-text);
            flex-shrink: 0;
        }

        .akn-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--akn-teal);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 12px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .akn-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: inherit;
            display: block;
        }

        .akn-nav {
            display: none;
            align-items: center;
            gap: 22px;
            font-size: 14px;
            font-weight: 500;
        }

        .akn-nav a {
            text-decoration: none;
            color: var(--akn-muted);
            white-space: nowrap;
            transition: color 0.15s ease;
        }

        .akn-nav a:hover {
            color: var(--akn-teal);
        }

        @media (min-width: 768px) {
            .akn-nav {
                display: flex;
            }
        }

        .akn-header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .akn-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            border-radius: 10px;
            background: var(--akn-teal);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease;
        }

        .akn-btn:hover {
            background: var(--akn-teal-dark);
        }

        .akn-menu-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid var(--akn-border);
            background: var(--akn-surface);
            color: var(--akn-text);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        @media (min-width: 768px) {
            .akn-menu-toggle,
            .akn-mobile-nav {
                display: none !important;
            }
        }

        .akn-mobile-nav {
            border-top: 1px solid var(--akn-border);
            background: var(--akn-surface);
            padding: 12px 16px 16px;
        }

        .akn-mobile-nav-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
        }

        .akn-mobile-nav-links a {
            text-decoration: none;
            color: var(--akn-muted);
            padding: 4px 0;
        }

        .akn-mobile-nav-links a:hover {
            color: var(--akn-teal);
        }

        /* Main & Shared Layout */
        .akn-main {
            flex: 1;
            padding-top: 32px;
            padding-bottom: 48px;
        }

        .akn-section {
            margin-bottom: 40px;
        }

        .akn-section-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .akn-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #0F766E;
            margin-bottom: 4px;
        }

        .akn-eyebrow::before {
            content: "";
            width: 14px;
            height: 2px;
            border-radius: 999px;
            background: #14B8A6;
        }

        .akn-card {
            background: var(--akn-surface);
            border: 1px solid var(--akn-border);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .akn-prodi-card {
            position: relative;
            background: linear-gradient(180deg, #F0FDFA 0%, #FFFFFF 36%);
            border: 1.5px solid #0F766E;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 8px 24px -14px rgba(15, 118, 110, 0.35);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .akn-prodi-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px -14px rgba(15, 118, 110, 0.45);
        }

        .akn-training-section {
            background: linear-gradient(180deg, #FFFFFF 0%, #F0FDFA 100%);
            border: 1px solid #CCFBF1;
            border-radius: 22px;
            padding: 24px;
        }

        .akn-training-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-top: 3px solid #0F766E;
            border-radius: 18px;
            padding: 20px 22px;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 4px 16px -12px rgba(15, 23, 42, 0.25);
            transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .akn-training-card.is-closed {
            border-top-color: #E11D48;
        }

        .akn-training-card:hover {
            transform: translateY(-3px);
            border-color: #99F6E4;
            box-shadow: 0 14px 26px -14px rgba(15, 118, 110, 0.28);
        }

        .akn-training-card-v2 {
            position: relative;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 18px;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 8px 24px -16px rgba(15, 23, 42, 0.28);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .akn-training-card-v2::before {
            content: "";
            display: block;
            height: 5px;
            width: 100%;
            background: linear-gradient(90deg, #0F766E 0%, #14B8A6 100%);
        }

        .akn-training-card-v2.is-cert::before {
            background: linear-gradient(90deg, #0284C7 0%, #0F766E 100%);
        }

        .akn-training-card-v2.is-closed::before {
            background: linear-gradient(90deg, #E11D48 0%, #FB7185 100%);
        }

        .akn-training-card-v2.is-closed {
            opacity: 0.92;
        }

        .akn-training-card-v2:hover {
            transform: translateY(-4px);
            border-color: #5EEAD4;
            box-shadow: 0 18px 32px -16px rgba(15, 118, 110, 0.35);
        }

        .akn-training-body {
            padding: 18px 20px 14px;
        }

        .akn-training-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .akn-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .akn-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: currentColor;
        }

        .akn-training-footer {
            margin-top: auto;
            padding: 14px 20px 16px;
            background: #F8FAFC;
            border-top: 1px solid #E2E8F0;
        }

        .akn-quota-track {
            height: 7px;
            border-radius: 999px;
            background: #E2E8F0;
            overflow: hidden;
            margin-top: 8px;
        }

        .akn-quota-bar-v2 {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #0F766E 0%, #14B8A6 100%);
            transition: width 0.25s ease;
        }

        .akn-training-cta {
            margin-top: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12.5px;
            font-weight: 700;
            color: #0F766E;
        }

        .akn-lab-card {
            background: linear-gradient(160deg, #FFFFFF 0%, #F8FAFC 100%);
            border: 1px solid #CBD5E1;
            border-radius: 18px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: border-color 0.18s ease, transform 0.18s ease;
        }

        .akn-lab-card:hover {
            border-color: #0F766E;
            transform: translateY(-2px);
        }

        .akn-lab-num {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #0F766E;
            color: #FFFFFF;
            font-weight: 700;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .akn-news-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-left: 4px solid #0F766E;
            border-radius: 16px;
            padding: 20px 22px;
            box-shadow: 0 4px 16px -14px rgba(15, 23, 42, 0.25);
        }

        .akn-news-card.is-sky {
            border-left-color: #0284C7;
        }

        .akn-media-frame {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 12px;
            overflow: hidden;
            background: linear-gradient(135deg, #CCFBF1 0%, #E0F2FE 100%);
            border: 1px solid #E2E8F0;
        }

        .akn-media-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .akn-media-fallback {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 12px;
            text-align: center;
            color: #115E59;
            font-size: 12px;
            font-weight: 600;
        }

        .akn-media-fallback span {
            font-size: 11px;
            font-weight: 400;
            color: #475569;
        }

        .akn-quota-bar {
            height: 5px;
            border-radius: 999px;
            background: #E2E8F0;
            overflow: hidden;
            margin-top: 8px;
        }

        .akn-quota-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #0F766E, #14B8A6);
        }

        .akn-grid-2 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .akn-grid-3 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        @media (min-width: 768px) {
            .akn-grid-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .akn-grid-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
            .akn-split-profile {
                display: grid;
                grid-template-columns: 1.35fr 1fr;
                gap: 20px;
                align-items: stretch;
            }
        }

        /* Footer (Kompak & Rapi) */
        .akn-footer {
            margin-top: auto;
            background: linear-gradient(135deg, #1E293B 0%, #134E4A 100%);
            border-top: 2px solid #14B8A6;
            padding-top: 22px;
            color: #CBD5E1;
            font-size: 12.5px;
            line-height: 1.5;
        }

        .akn-footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            padding-bottom: 18px;
        }

        @media (min-width: 768px) {
            .akn-footer-grid {
                grid-template-columns: 1.45fr 0.85fr 0.85fr 1.2fr;
                gap: 24px;
                align-items: start;
            }
        }

        .akn-footer-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #99F6E4;
            margin-bottom: 7px;
        }

        .akn-footer-links {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .akn-footer-links a {
            color: #CBD5E1;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .akn-footer-links a:hover {
            color: #FFFFFF;
        }

        .akn-footer-bottom {
            background: rgba(15, 23, 42, 0.32);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 9px 0;
            font-size: 11.5px;
            color: #94A3B8;
        }

        .akn-footer-bottom-inner {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        @media (min-width: 640px) {
            .akn-footer-bottom-inner {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    @php
        $aknLogo = collect([
            'images/logo-akn.jpeg',
            'images/logo-akn.jpg',
            'images/logo-akn.png',
            'images/logo-akn.webp',
            'images/logo-akn.svg',
        ])->first(fn ($path) => is_file(public_path($path)) && filesize(public_path($path)) > 0);
        $aknLogoVersion = $aknLogo ? filemtime(public_path($aknLogo)) : null;
    @endphp

    <header class="akn-header">
        <div class="akn-container akn-header-inner">
            <a href="{{ route('home') }}" class="akn-brand">
                <span class="akn-logo">
                    @if ($aknLogo)
                        <img src="{{ asset($aknLogo) }}?v={{ $aknLogoVersion }}" alt="Logo Akademi Keperawatan Nusantara">
                    @else
                        AKN
                    @endif
                </span>
                <div>
                    <div class="font-display" style="font-size:14px;font-weight:700;line-height:1.15;">Akademi Keperawatan</div>
                    <div style="font-size:11px;color:#64748B;">Nusantara</div>
                </div>
            </a>

            <nav class="akn-nav" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('profil') }}">Profil</a>
                <a href="{{ route('home') }}#prodi">Program Studi</a>
                <a href="{{ route('home') }}#fasilitas">Fasilitas</a>
                <a href="{{ route('pelatihan.index') }}">Pelatihan</a>
                <a href="{{ route('home') }}#berita">Berita</a>
            </nav>

            <div class="akn-header-actions">
                <button
                    type="button"
                    class="akn-menu-toggle"
                    aria-expanded="false"
                    aria-controls="aknMobileNav"
                    onclick="const nav = document.getElementById('aknMobileNav'); const expanded = this.getAttribute('aria-expanded') === 'true'; this.setAttribute('aria-expanded', String(!expanded)); nav.hidden = expanded;"
                >
                    Menu
                </button>

                @auth
                    @php
                        $isEditor = (auth()->user()->role ?? null) === 'editor';
                    @endphp
                    <a href="{{ route('admin.trainings.index') }}" class="akn-btn">
                        {{ $isEditor ? 'Panel Editor' : 'Panel Admin' }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="akn-btn">Login hanya untuk staff</a>
                @endauth
            </div>
        </div>

        <div id="aknMobileNav" class="akn-mobile-nav" hidden>
            <div class="akn-container akn-mobile-nav-links">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('profil') }}">Profil</a>
                <a href="{{ route('home') }}#prodi">Program Studi</a>
                <a href="{{ route('home') }}#fasilitas">Fasilitas</a>
                <a href="{{ route('pelatihan.index') }}">Pelatihan</a>
                <a href="{{ route('home') }}#berita">Berita</a>
            </div>
        </div>
    </header>

    <main class="akn-main">
        <div class="akn-container">
            @if (session('status'))
                <div class="akn-card" style="margin-bottom:20px;border-color:#99F6E4;background:#F0FDFA;color:#115E59;font-size:14px;">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="akn-footer">
        <div class="akn-container akn-footer-grid">
            <div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="akn-logo" style="width:28px;height:28px;border-radius:8px;font-size:10.5px;">
                        @if ($aknLogo)
                            <img src="{{ asset($aknLogo) }}?v={{ $aknLogoVersion }}" alt="Logo Akademi Keperawatan Nusantara">
                        @else
                            AKN
                        @endif
                    </span>
                    <span class="font-display" style="font-size:14px;font-weight:700;color:#FFFFFF;">
                        Akademi Keperawatan Nusantara
                    </span>
                </div>
                <p style="margin:7px 0 0;color:#94A3B8;max-width:44ch;">
                    Pendidikan vokasi keperawatan, pelatihan klinis, dan sertifikasi.
                </p>
            </div>

            <div>
                <div class="akn-footer-title">Profil</div>
                <div class="akn-footer-links">
                    <a href="{{ route('profil') }}">Profil Institusi</a>
                    <a href="{{ route('home') }}#sambutan">Sambutan & Visi Misi</a>
                    <a href="{{ route('home') }}#prodi">Program Studi</a>
                    <a href="{{ route('home') }}#fasilitas">Laboratorium</a>
                    <a href="{{ route('home') }}#berita">Berita Kampus</a>
                </div>
            </div>

            <div>
                <div class="akn-footer-title">Portal</div>
                <div class="akn-footer-links">
                    <a href="{{ route('pelatihan.index') }}">Jadwal Pelatihan</a>
                    <a href="{{ route('pelatihan.index', ['status' => 'Buka']) }}">Pendaftaran Buka</a>
                    <a href="{{ route('login') }}">Masuk Pengelola</a>
                </div>
            </div>

            <div>
                <div class="akn-footer-title">Kontak</div>
                <div style="display:flex;flex-direction:column;gap:3px;color:#E2E8F0;">
                    <span>Jl. Kesehatan Nusantara No. 11, Banjarmasin</span>
                    <span>humas@akpernusantara.ac.id</span>
                    <span style="color:#94A3B8;">Senin–Jumat, 08.00–16.00 WITA</span>
                </div>
            </div>
        </div>

        <div class="akn-footer-bottom">
            <div class="akn-container akn-footer-bottom-inner">
                <span>© {{ date('Y') }} Akademi Keperawatan Nusantara</span>
                <span>Portal Informasi & Sertifikasi Keperawatan</span>
            </div>
        </div>
    </footer>
</body>
</html>
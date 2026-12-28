@extends('layouts.public')

@section('title', 'Beranda — Akademi Keperawatan Nusantara')

@section('content')
    {{-- Hero --}}
    <section class="akn-section akn-card" style="padding:32px;background:linear-gradient(135deg,#FFFFFF 0%,#F0FDFA 100%);border-color:#CCFBF1;">
        <div class="akn-grid-2" style="align-items:center;gap:28px;">
            <div>
                <span style="display:inline-block;padding:5px 12px;border-radius:999px;background:#CCFBF1;color:#115E59;font-size:12px;font-weight:700;">
                    Terakreditasi LAM-PTKes
                </span>
                <h1 style="margin:14px 0 12px;font-size:clamp(28px,4vw,42px);line-height:1.15;font-weight:800;color:#0F172A;">
                    Mencetak Perawat Profesional, Kompeten, dan Berempati
                </h1>
                <p style="margin:0 0 20px;font-size:15px;line-height:1.65;color:#475569;">
                    Portal resmi Akademi Keperawatan Nusantara menyediakan layanan informasi akademik, pendaftaran mahasiswa baru, serta jadwal pelatihan dan sertifikasi kompetensi tenaga kesehatan.
                </p>
                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                    <a href="{{ route('pelatihan.index', ['status' => 'Buka']) }}" class="akn-btn" style="padding:11px 18px;font-size:14px;">
                        Jadwal Pelatihan &amp; Sertifikasi
                    </a>
                    <a href="#prodi" style="display:inline-flex;align-items:center;padding:11px 18px;border-radius:10px;border:1px solid #CBD5E1;background:#fff;color:#334155;font-size:14px;font-weight:600;text-decoration:none;">
                        Info Pendaftaran
                    </a>
                </div>
                <div class="akn-grid-3" style="margin-top:24px;padding-top:20px;border-top:1px solid #CCFBF1;gap:12px;">
                    <div>
                        <div class="font-display" style="font-size:20px;font-weight:700;color:#0F766E;">98,4%</div>
                        <div style="font-size:12px;color:#64748B;">Lulus UKNI Nasional</div>
                    </div>
                    <div>
                        <div class="font-display" style="font-size:20px;font-weight:700;color:#0F766E;">42+</div>
                        <div style="font-size:12px;color:#64748B;">RS Mitra Klinik</div>
                    </div>
                    <div>
                        <div class="font-display" style="font-size:20px;font-weight:700;color:#0F766E;">12</div>
                        <div style="font-size:12px;color:#64748B;">Lab Skill &amp; Medis</div>
                    </div>
                </div>
            </div>

            <div style="border-radius:16px;overflow:hidden;border:1.5px solid #99F6E4;background:#F1F5F9;min-height:240px;display:flex;align-items:center;justify-content:center;box-shadow:0 12px 28px -18px rgba(15,118,110,0.45);">
                @php
                    $heroImage = collect([
                        'images/hero-nursing.jpg',
                        'images/hero-nursing.jpeg',
                        'images/hero-nursing.webp',
                        'images/hero-nursing.png',
                        'images/hero-nursing.svg',
                    ])->first(fn ($path) => is_file(public_path($path)) && filesize(public_path($path)) > 0);
                @endphp

                @if ($heroImage)
                    <img src="{{ asset($heroImage) }}?v={{ filemtime(public_path($heroImage)) }}" alt="Tim praktik keperawatan Akademi Keperawatan Nusantara" style="width:100%;height:300px;object-fit:cover;display:block;">
                @else
                    <div style="padding:24px;text-align:center;">
                        <div style="font-weight:700;color:#0F766E;">Praktik Klinik Keperawatan</div>
                        <div style="margin-top:6px;font-size:12px;color:#64748B;">Simpan foto di public/images/hero-nursing.jpg</div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Sambutan Direktur & Visi Misi --}}
    <section id="sambutan" class="akn-section akn-split-profile">
        <div class="akn-card" style="display:flex;flex-direction:column;justify-content:space-between;border-left:4px solid #0F766E;">
            <div>
                <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#0F766E;">Sambutan Direktur</div>
                <blockquote style="margin:12px 0 0;font-size:15px;line-height:1.7;color:#334155;">
                    &ldquo;Selamat datang di portal resmi Akademi Keperawatan Nusantara. Di tengah dinamika layanan kesehatan modern, kami berkomitmen menyelenggarakan pendidikan keperawatan yang memadukan ketajaman klinis, keterampilan teknologi medis, serta kepekaan etika kemanusiaan.&rdquo;
                </blockquote>
            </div>
            <div style="margin-top:20px;padding-top:16px;border-top:1px solid #F1F5F9;display:flex;align-items:center;gap:12px;">
                @php
                    $direkturFoto = collect([
                        'images/foto-direktur.jpeg',
                        'images/foto-direktur.jpg',
                        'images/foto-direktur.webp',
                        'images/foto-direktur.png',
                        'images/direktur.jpeg',
                    ])->first(fn ($path) => is_file(public_path($path)) && filesize(public_path($path)) > 0);
                @endphp

                @if ($direkturFoto)
                    <img
                        src="{{ asset($direkturFoto) }}?v={{ filemtime(public_path($direkturFoto)) }}"
                        alt="Dr. Ns. Ratna Kusumawardani, M.Kep."
                        style="width:44px;height:44px;border-radius:999px;object-fit:cover;object-position:top;flex-shrink:0;border:2px solid #0F766E;"
                    >
                @else
                    <div style="width:42px;height:42px;border-radius:999px;background:#0F766E;color:#fff;font-weight:700;font-size:13px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">RK</div>
                @endif
                <div>
                    <div style="font-weight:700;font-size:14px;color:#0F172A;">Dr. Ns. Ratna Kusumawardani, M.Kep.</div>
                    <div style="font-size:12px;color:#64748B;">Direktur Akademi Keperawatan Nusantara</div>
                </div>
            </div>
        </div>

        <div class="akn-card" style="background:linear-gradient(180deg,#F8FAFC 0%,#F0F9FF 100%);border-color:#BAE6FD;">
            <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#0284C7;">Visi &amp; Misi</div>
            <p style="margin:10px 0 14px;font-size:15px;font-weight:600;line-height:1.5;color:#0F172A;">
                Menjadi institusi pendidikan vokasi keperawatan yang unggul dan adaptif terhadap layanan kesehatan digital.
            </p>
            <ul style="margin:0;padding-left:18px;display:flex;flex-direction:column;gap:8px;font-size:13px;line-height:1.6;color:#475569;">
                <li>Menyelenggarakan pendidikan vokasi keperawatan berbasis bukti klinis.</li>
                <li>Mengembangkan riset terapan dan pengabdian masyarakat di bidang keperawatan.</li>
                <li>Memperkuat tata kelola dan layanan informasi digital kampus.</li>
            </ul>
        </div>
    </section>

    {{-- Program Studi --}}
    <section id="prodi" class="akn-section">
        <div class="akn-section-head">
            <div>
                <div class="akn-eyebrow">Akademik</div>
                <h2 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">Program Studi Terakreditasi</h2>
                <p style="margin:4px 0 0;font-size:14px;color:#64748B;">Pilihan jenjang pendidikan keperawatan dengan standar praktik klinik.</p>
            </div>
        </div>
        <div class="akn-grid-3">
            @foreach ([
                ['01', 'D-III Keperawatan', 'Diploma III', 'Baik Sekali', 'Asuhan keperawatan dasar, medikal bedah, dan gawat darurat.'],
                ['02', 'D-IV Keperawatan', 'Sarjana Terapan', 'Baik Sekali', 'Manajemen asuhan klinis, komunitas, dan inovasi layanan.'],
                ['03', 'Pendidikan Profesi Ners', 'Profesi', 'Terakreditasi', 'Praktik klinik intensif di rumah sakit jejaring dan puskesmas.'],
            ] as [$kode, $nama, $jenjang, $akreditasi, $desc])
                <div class="akn-prodi-card">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                        <span style="padding:4px 10px;border-radius:8px;background:#CCFBF1;color:#115E59;font-size:12px;font-weight:700;">{{ $jenjang }}</span>
                        <span style="font-size:12px;font-weight:600;color:#0F766E;">{{ $kode }} &bull; {{ $akreditasi }}</span>
                    </div>
                    <h3 style="margin:14px 0 6px;font-size:18px;font-weight:700;color:#0F172A;">{{ $nama }}</h3>
                    <p style="margin:0;font-size:14px;line-height:1.6;color:#475569;">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Jadwal Pelatihan & Sertifikasi --}}
    <section class="akn-section akn-training-section">
        <div class="akn-section-head">
            <div>
                <div class="akn-eyebrow">Kompetensi</div>
                <h2 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">Jadwal Pelatihan &amp; Sertifikasi Terbaru</h2>
                <p style="margin:4px 0 0;font-size:14px;color:#475569;">Pantau ketersediaan kuota dan status pendaftaran.</p>
            </div>
            <a href="{{ route('pelatihan.index') }}" class="akn-btn" style="padding:8px 14px;font-size:13px;">
                Filter lengkap &rarr;
            </a>
        </div>

        <div class="akn-grid-3">
            @forelse ($jadwalUnggulan ?? collect() as $training)
                @php
                    $statusLower = strtolower((string) $training->status);
                    $categoryLower = strtolower((string) $training->category);
                    $isClosed = $statusLower === 'tutup';
                    $isCert = str_contains($categoryLower, 'sertif');

                    $badgeBg = $statusLower === 'buka' ? '#ECFDF5' : ($isClosed ? '#FFF1F2' : '#F1F5F9');
                    $badgeColor = $statusLower === 'buka' ? '#047857' : ($isClosed ? '#BE123C' : '#334155');
                    $catBg = $isCert ? '#E0F2FE' : '#F0FDFA';
                    $catColor = $isCert ? '#0369A1' : '#0F766E';

                    $quotaNum = max(0, (int) $training->quota);
                    $quotaMax = max($quotaNum, 10);
                    $quotaPct = $isClosed || $quotaNum === 0 ? 0 : min(100, (int) round(($quotaNum / $quotaMax) * 100));
                    $quotaLabel = $isClosed || $quotaNum === 0 ? 'Penuh' : ($quotaNum <= 4 ? 'Terbatas' : 'Tersedia');

                    $cardClasses = 'akn-training-card-v2';
                    if ($isClosed) {
                        $cardClasses .= ' is-closed';
                    } elseif ($isCert) {
                        $cardClasses .= ' is-cert';
                    }
                @endphp

                <a href="{{ route('pelatihan.show', $training) }}" class="{{ $cardClasses }}">
                    <div class="akn-training-body">
                        <div class="akn-training-top">
                            <span style="padding:4px 10px;border-radius:8px;background:{{ $catBg }};color:{{ $catColor }};font-size:11.5px;font-weight:700;">
                                {{ $training->category }}
                            </span>
                            <span class="akn-status-pill" style="background:{{ $badgeBg }};color:{{ $badgeColor }};">
                                <span class="akn-status-dot"></span>
                                {{ $training->status }}
                            </span>
                        </div>

                        <h3 style="margin:14px 0 8px;font-size:17px;font-weight:700;line-height:1.38;color:#0F172A;">
                            {{ $training->title }}
                        </h3>

                        <div style="display:flex;align-items:center;gap:6px;font-size:12.5px;color:#475569;">
                            <span style="width:6px;height:6px;border-radius:999px;background:#0F766E;flex-shrink:0;"></span>
                            <span>{{ $training->location }}</span>
                        </div>
                    </div>

                    <div class="akn-training-footer">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:12px;">
                            <span style="color:#64748B;">Kuota: <strong style="color:#0F172A;">{{ $training->quota }}</strong></span>
                            <span style="font-weight:700;color:{{ $isClosed ? '#BE123C' : '#0F766E' }};">{{ $quotaLabel }}</span>
                        </div>

                        <div class="akn-quota-track">
                            <div
                                class="akn-quota-bar-v2"
                                style="width:{{ $quotaPct }}%;{{ $isClosed ? 'background:#FDA4AF;' : ($isCert ? 'background:linear-gradient(90deg,#0284C7,#14B8A6);' : '') }}"
                            ></div>
                        </div>

                        <div class="akn-training-cta">
                            <span>{{ $isClosed ? 'Lihat Arsip Jadwal' : 'Daftar / Detail Jadwal' }}</span>
                            <span>&rarr;</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="akn-card" style="grid-column:1/-1;color:#64748B;font-size:14px;">
                    Belum ada jadwal pelatihan atau sertifikasi yang ditampilkan.
                </div>
            @endforelse
        </div>
    </section>

    {{-- Fasilitas Laboratorium --}}
    <section id="fasilitas" class="akn-section" style="background:#F0FDFA;border:1px solid #CCFBF1;border-radius:22px;padding:24px;">
        <div class="akn-section-head">
            <div>
                <div class="akn-eyebrow">Sarana Praktik</div>
                <h2 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">Fasilitas Laboratorium Keperawatan</h2>
                <p style="margin:4px 0 0;font-size:14px;color:#475569;">Sarana simulasi klinis untuk mengasah keterampilan sebelum praktik rumah sakit.</p>
            </div>
        </div>
        <div class="akn-grid-3">
            @foreach ([
                ['L1', 'lab-dasar', 'Lab Keperawatan Dasar &amp; KMB', 'Manekin pasien, bed unit, dan perangkat pemantauan tanda vital.'],
                ['L2', 'lab-igd', 'Lab Gawat Darurat &amp; BHD', 'Simulasi resusitasi jantung paru, triase, dan penanganan trauma.'],
                ['L3', 'lab-maternitas', 'Lab Maternitas &amp; Anak', 'Simulator perawatan neonatal, laktasi, dan edukasi keluarga.'],
            ] as [$kodeLab, $slugFoto, $lab, $ket])
                @php
                    $labFoto = collect([
                        "images/{$slugFoto}.jpg",
                        "images/{$slugFoto}.jpeg",
                        "images/{$slugFoto}.webp",
                        "images/{$slugFoto}.png",
                    ])->first(fn ($path) => is_file(public_path($path)) && filesize(public_path($path)) > 0);
                @endphp
                <div class="akn-lab-card">
                    <div class="akn-media-frame">
                        @if ($labFoto)
                            <img src="{{ asset($labFoto) }}?v={{ filemtime(public_path($labFoto)) }}" alt="{!! strip_tags($lab) !!}">
                        @else
                            <div class="akn-media-fallback">
                                {{ $kodeLab }} &bull; Foto Lab
                                <span>images/{{ $slugFoto }}.jpg</span>
                            </div>
                        @endif
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:4px;">
                        <span class="akn-lab-num">{{ $kodeLab }}</span>
                        <span style="font-size:11px;font-weight:600;color:#0F766E;background:#F0FDFA;padding:3px 8px;border-radius:999px;">Simulasi Klinis</span>
                    </div>
                    <h3 style="margin:2px 0 0;font-size:16px;font-weight:700;color:#0F172A;">{!! $lab !!}</h3>
                    <p style="margin:0;font-size:14px;line-height:1.6;color:#475569;">{{ $ket }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section id="berita" class="akn-section" style="margin-bottom:0;">
        <div class="akn-section-head">
            <div>
                <div class="akn-eyebrow">Informasi</div>
                <h2 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">Berita &amp; Pengumuman Resmi</h2>
                <p style="margin:4px 0 0;font-size:14px;color:#64748B;">Informasi akademik terbaru untuk mahasiswa dan mitra.</p>
            </div>
        </div>
        <div class="akn-grid-2">
            @foreach ([
                [
                    'is-teal',
                    'berita-sertifikasi',
                    'Pengumuman',
                    '#0F766E',
                    'Akademik',
                    'Pendaftaran Uji Sertifikasi Kompetensi Gelombang I',
                    'Mahasiswa tingkat akhir dan alumni dapat melengkapi berkas portofolio di bagian akademik.',
                ],
                [
                    'is-sky',
                    'berita-rs',
                    'Berita',
                    '#0284C7',
                    'Kemitraan',
                    'Perluasan Jejaring Praktik Klinik Rumah Sakit Daerah',
                    'Penambahan wahana praktik untuk mendukung rotasi stase keperawatan medikal bedah dan komunitas.',
                ],
            ] as [$varian, $slugBerita, $label, $warnaLabel, $meta, $judul, $ringkasan])
                @php
                    $beritaFoto = collect([
                        "images/{$slugBerita}.jpg",
                        "images/{$slugBerita}.jpeg",
                        "images/{$slugBerita}.webp",
                        "images/{$slugBerita}.png",
                    ])->first(fn ($path) => is_file(public_path($path)) && filesize(public_path($path)) > 0);
                @endphp
                <article class="akn-news-card {{ $varian === 'is-sky' ? 'is-sky' : '' }}" style="display:flex;flex-direction:column;gap:12px;">
                    <div class="akn-media-frame" style="aspect-ratio:16 / 9;">
                        @if ($beritaFoto)
                            <img src="{{ asset($beritaFoto) }}?v={{ filemtime(public_path($beritaFoto)) }}" alt="{{ $judul }}">
                        @else
                            <div class="akn-media-fallback">
                                {{ $label }}
                                <span>images/{{ $slugBerita }}.jpg</span>
                            </div>
                        @endif
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                            <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:{{ $warnaLabel }};">{{ $label }}</span>
                            <span style="font-size:11px;color:#64748B;">{{ $meta }}</span>
                        </div>
                        <h3 style="margin:8px 0 6px;font-size:16px;font-weight:700;color:#0F172A;">{{ $judul }}</h3>
                        <p style="margin:0;font-size:14px;line-height:1.6;color:#475569;">{{ $ringkasan }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
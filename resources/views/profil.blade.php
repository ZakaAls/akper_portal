@extends('layouts.public')

@section('title', 'Profil — Akademi Keperawatan Nusantara')

@section('content')
    <section class="akn-section akn-card" style="padding:28px;background:linear-gradient(135deg,#FFFFFF 0%,#F0FDFA 100%);border-color:#CCFBF1;">
        <span style="display:inline-block;padding:4px 12px;border-radius:999px;background:#CCFBF1;color:#115E59;font-size:12px;font-weight:700;">
            Profil Institusi
        </span>
        <h1 style="margin:12px 0 8px;font-size:30px;font-weight:800;color:#0F172A;">
            Akademi Keperawatan Nusantara
        </h1>
        <p style="margin:0;max-width:72ch;color:#475569;line-height:1.65;">
            Institusi pendidikan vokasi keperawatan yang berfokus pada kompetensi klinis, kesiapan praktik rumah sakit mitra, serta sertifikasi tenaga kesehatan.
        </p>
    </section>

    <section class="akn-section akn-grid-3" style="gap:16px;">
        <div class="akn-card">
            <div style="font-size:12px;font-weight:700;color:#0F766E;text-transform:uppercase;">Akreditasi</div>
            <div style="margin-top:6px;font-size:18px;font-weight:700;color:#0F172A;">LAM-PTKes</div>
            <p style="margin:6px 0 0;font-size:13px;color:#64748B;">Standar mutu kurikulum, dosen, dan sarana praktik klinik.</p>
        </div>
        <div class="akn-card">
            <div style="font-size:12px;font-weight:700;color:#0F766E;text-transform:uppercase;">Pimpinan</div>
            <div style="margin-top:6px;font-size:18px;font-weight:700;color:#0F172A;">Dr. Ns. Ratna Kusumawardani, M.Kep.</div>
            <p style="margin:6px 0 0;font-size:13px;color:#64748B;">Direktur Akademi Keperawatan Nusantara.</p>
        </div>
        <div class="akn-card">
            <div style="font-size:12px;font-weight:700;color:#0F766E;text-transform:uppercase;">Jejaring</div>
            <div style="margin-top:6px;font-size:18px;font-weight:700;color:#0F172A;">42+ RS Mitra</div>
            <p style="margin:6px 0 0;font-size:13px;color:#64748B;">Wahana praktik klinik dan uji kompetensi mahasiswa.</p>
        </div>
    </section>

    <section class="akn-section akn-card" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
        @if (file_exists(public_path('images/direktur.jpeg')))
            <img src="{{ asset('images/direktur.jpeg') }}" alt="Dr. Ns. Ratna Kusumawardani, M.Kep." style="width:72px;height:72px;border-radius:999px;object-fit:cover;object-position:top;border:2px solid #99F6E4;">
        @endif
        <div style="flex:1;min-width:240px;">
            <div style="font-size:12px;font-weight:700;color:#0F766E;text-transform:uppercase;">Sambutan &amp; Komitmen</div>
            <p style="margin:6px 0 0;color:#334155;line-height:1.65;">
                Memadukan ketajaman klinis, pemanfaatan teknologi informasi kesehatan, dan etika pelayanan keperawatan.
            </p>
        </div>
    </section>
@endsection
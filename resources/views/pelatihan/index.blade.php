@extends('layouts.public')

@section('title', 'Jadwal Pelatihan & Sertifikasi')

@section('content')
@php
    $kategoriAktif = $kategoriAktif ?? request('kategori', 'Semua');
    $statusAktif = $statusAktif ?? request('status', 'Semua');

    $buildFilterUrl = function (string $nextKategori, string $nextStatus) {
        $params = [];
        if ($nextKategori !== 'Semua') {
            $params['kategori'] = $nextKategori;
        }
        if ($nextStatus !== 'Semua') {
            $params['status'] = $nextStatus;
        }
        return route('pelatihan.index', $params);
    };
@endphp

<div>
    <div class="akn-section-head">
        <div>
            <div class="akn-eyebrow">Kompetensi</div>
            <h1 style="margin:0;font-size:28px;font-weight:800;color:#0F172A;">Jadwal Pelatihan &amp; Sertifikasi</h1>
            <p style="margin:4px 0 0;font-size:14px;color:#64748B;">Saring jadwal berdasarkan kategori dan status pendaftaran.</p>
        </div>
        @if ($kategoriAktif !== 'Semua' || $statusAktif !== 'Semua')
            <a href="{{ route('pelatihan.index') }}" style="padding:7px 12px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#334155;font-size:13px;font-weight:600;text-decoration:none;">
                Reset filter
            </a>
        @endif
    </div>

    {{-- Bar Filter (Link GET langsung, tanpa bergantung Alpine.js) --}}
    <div class="akn-card" style="padding:16px 20px;display:flex;flex-direction:column;gap:14px;">
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;">
            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                <span style="font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#64748B;margin-right:4px;">Kategori:</span>
                @foreach (['Semua', 'Pelatihan', 'Sertifikasi'] as $kat)
                    @php $activeKat = $kategoriAktif === $kat; @endphp
                    <a
                        href="{{ $buildFilterUrl($kat, $statusAktif) }}"
                        style="display:inline-flex;align-items:center;padding:6px 12px;border-radius:9px;font-size:13px;font-weight:{{ $activeKat ? '700' : '500' }};text-decoration:none;transition:all .15s ease;{{ $activeKat ? 'background:#0F766E;color:#FFFFFF;' : 'background:#F1F5F9;color:#334155;' }}"
                    >
                        {{ $kat }}
                    </a>
                @endforeach
            </div>

            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                <span style="font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#64748B;margin-right:4px;">Status:</span>
                @foreach (['Semua', 'Buka', 'Tutup'] as $st)
                    @php $activeSt = $statusAktif === $st; @endphp
                    <a
                        href="{{ $buildFilterUrl($kategoriAktif, $st) }}"
                        style="display:inline-flex;align-items:center;padding:6px 12px;border-radius:9px;font-size:13px;font-weight:{{ $activeSt ? '700' : '500' }};text-decoration:none;transition:all .15s ease;{{ $activeSt ? 'background:#0F172A;color:#FFFFFF;' : 'background:#F1F5F9;color:#334155;' }}"
                    >
                        {{ $st }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Daftar Jadwal --}}
    <div class="akn-grid-2" style="margin-top:24px;">
        @forelse ($jadwal as $item)
            @php
                $statusLower = strtolower((string) $item->status);
                $categoryLower = strtolower((string) $item->category);
                $isClosed = $statusLower === 'tutup';
                $isCert = str_contains($categoryLower, 'sertif');

                $badgeBg = $statusLower === 'buka' ? '#ECFDF5' : ($isClosed ? '#FFF1F2' : '#F1F5F9');
                $badgeColor = $statusLower === 'buka' ? '#047857' : ($isClosed ? '#BE123C' : '#334155');
                $catBg = $isCert ? '#E0F2FE' : '#F0FDFA';
                $catColor = $isCert ? '#0369A1' : '#0F766E';

                $quotaNum = max(0, (int) $item->quota);
                $quotaMax = max($quotaNum, 10);
                $quotaPct = $isClosed || $quotaNum === 0 ? 0 : min(100, (int) round(($quotaNum / $quotaMax) * 100));

                $cardClasses = 'akn-training-card-v2';
                if ($isClosed) {
                    $cardClasses .= ' is-closed';
                } elseif ($isCert) {
                    $cardClasses .= ' is-cert';
                }
            @endphp

            <a href="{{ route('pelatihan.show', $item) }}" class="{{ $cardClasses }}">
                <div class="akn-training-body">
                    <div class="akn-training-top">
                        <span style="padding:4px 10px;border-radius:8px;background:{{ $catBg }};color:{{ $catColor }};font-size:11.5px;font-weight:700;">
                            {{ $item->category }}
                        </span>
                        <span class="akn-status-pill" style="background:{{ $badgeBg }};color:{{ $badgeColor }};">
                            <span class="akn-status-dot"></span>
                            {{ $item->status }}
                        </span>
                    </div>

                    <h2 style="margin:14px 0 8px;font-size:18px;font-weight:700;line-height:1.35;color:#0F172A;">
                        {{ $item->title }}
                    </h2>

                    <div style="font-size:13px;color:#475569;">
                        {{ $item->schedule_date }} &middot; {{ $item->location }}
                    </div>
                </div>

                <div class="akn-training-footer">
                    <div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;">
                        <span style="color:#64748B;">Kuota: <strong style="color:#0F172A;">{{ $item->quota }}</strong></span>
                        <span style="font-weight:700;color:{{ $isClosed ? '#BE123C' : '#0F766E' }};">
                            {{ $isClosed || $quotaNum === 0 ? 'Penuh' : 'Tersedia' }}
                        </span>
                    </div>
                    <div class="akn-quota-track">
                        <div class="akn-quota-bar-v2" style="width:{{ $quotaPct }}%;{{ $isClosed ? 'background:#FDA4AF;' : '' }}"></div>
                    </div>
                    <div class="akn-training-cta">
                        <span>{{ $isClosed ? 'Lihat Arsip Jadwal' : 'Daftar / Detail Jadwal' }}</span>
                        <span>&rarr;</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="akn-card" style="grid-column:1/-1;border-style:dashed;text-align:center;color:#64748B;font-size:14px;">
                Tidak ada jadwal yang cocok dengan filter ini.
            </div>
        @endforelse
    </div>
</div>
@endsection
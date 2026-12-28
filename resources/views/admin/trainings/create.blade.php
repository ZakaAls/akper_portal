@extends('layouts.public')

@section('title', 'Tambah Jadwal Pelatihan — Admin')

@section('content')
    <section class="akn-card" style="max-width:760px;">
        <h1 style="margin:0 0 16px;font-size:22px;font-weight:700;">Tambah Jadwal Pelatihan &amp; Sertifikasi</h1>

        @if ($errors->any())
            <div style="margin-bottom:16px;padding:12px 14px;border-radius:10px;background:#FFF1F2;color:#BE123C;font-size:13px;">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.trainings.store') }}" method="POST" style="display:flex;flex-direction:column;gap:14px;">
            @csrf

            <div>
                <label for="title" style="display:block;font-size:13px;font-weight:600;margin-bottom:4px;">Judul</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required style="width:100%;padding:9px 12px;border:1px solid #CBD5E1;border-radius:10px;">
                @error('title')
                    <div style="margin-top:4px;font-size:12px;color:#BE123C;">{{ $message }}</div>
                @enderror
            </div>

            <div class="akn-grid-2">
                <div>
                    <label for="category" style="display:block;font-size:13px;font-weight:600;margin-bottom:4px;">Kategori</label>
                    <input id="category" type="text" name="category" value="{{ old('category') }}" placeholder="Pelatihan / Sertifikasi" required style="width:100%;padding:9px 12px;border:1px solid #CBD5E1;border-radius:10px;">
                    @error('category')
                        <div style="margin-top:4px;font-size:12px;color:#BE123C;">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="status" style="display:block;font-size:13px;font-weight:600;margin-bottom:4px;">Status</label>
                    <select id="status" name="status" required style="width:100%;padding:9px 12px;border:1px solid #CBD5E1;border-radius:10px;">
                        <option value="Buka" @selected(old('status') === 'Buka')>Buka</option>
                        <option value="Tutup" @selected(old('status') === 'Tutup')>Tutup</option>
                    </select>
                    @error('status')
                        <div style="margin-top:4px;font-size:12px;color:#BE123C;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="akn-grid-2">
                <div>
                    <label for="schedule_date" style="display:block;font-size:13px;font-weight:600;margin-bottom:4px;">Tanggal Jadwal</label>
                    <input id="schedule_date" type="date" name="schedule_date" value="{{ old('schedule_date') }}" required style="width:100%;padding:9px 12px;border:1px solid #CBD5E1;border-radius:10px;">
                    @error('schedule_date')
                        <div style="margin-top:4px;font-size:12px;color:#BE123C;">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="location" style="display:block;font-size:13px;font-weight:600;margin-bottom:4px;">Lokasi</label>
                    <input id="location" type="text" name="location" value="{{ old('location') }}" required style="width:100%;padding:9px 12px;border:1px solid #CBD5E1;border-radius:10px;">
                    @error('location')
                        <div style="margin-top:4px;font-size:12px;color:#BE123C;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="akn-grid-2">
                <div>
                    <label for="quota" style="display:block;font-size:13px;font-weight:600;margin-bottom:4px;">Kuota</label>
                    <input id="quota" type="number" name="quota" min="0" value="{{ old('quota', 20) }}" required style="width:100%;padding:9px 12px;border:1px solid #CBD5E1;border-radius:10px;">
                    @error('quota')
                        <div style="margin-top:4px;font-size:12px;color:#BE123C;">{{ $message }}</div>
                    @enderror
                </div>
                <div></div>
            </div>

            <div style="display:flex;gap:10px;margin-top:6px;">
                <button type="submit" class="akn-btn" style="border:0;cursor:pointer;">Simpan</button>
                <a href="{{ route('admin.trainings.index') }}" style="display:inline-flex;align-items:center;padding:9px 14px;border-radius:10px;border:1px solid #CBD5E1;color:#334155;text-decoration:none;font-size:13px;font-weight:600;">
                    Batal
                </a>
            </div>
        </form>
    </section>
@endsection
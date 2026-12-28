@extends('layouts.public')

@section('title', 'Edit Jadwal Pelatihan')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Edit Jadwal Pelatihan</h1>
            <p class="mt-1 text-sm text-slate-600">{{ $training->title }}</p>
        </div>
        <a href="{{ route('admin.trainings.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.trainings.update', $training) }}" enctype="multipart/form-data" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="mb-1 block text-sm font-medium text-slate-700">Judul</label>
            <input id="title" type="text" name="title" value="{{ old('title', $training->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label for="category" class="mb-1 block text-sm font-medium text-slate-700">Kategori</label>
            <input id="category" type="text" name="category" value="{{ old('category', $training->category) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Status</label>
            <input id="status" type="text" name="status" value="{{ old('status', $training->status) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>

        <div>
            <label for="description" class="mb-1 block text-sm font-medium text-slate-700">Deskripsi</label>
            <textarea id="description" name="description" rows="4" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $training->description ?? '') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.trainings.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
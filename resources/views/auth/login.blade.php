@extends('layouts.public')

@section('title', 'Login — Akademi Keperawatan Nusantara')

@section('content')
<div class="flex min-h-[70vh] items-center justify-center py-6">
    <div class="grid w-full max-w-4xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-200/60 md:grid-cols-2">
        {{-- Panel Kiri (Visual & Branding) --}}
        <div class="relative hidden flex-col justify-between bg-gradient-to-br from-teal-900 via-teal-800 to-teal-700 p-10 text-white md:flex">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-medium backdrop-blur-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                    Portal Resmi Akademik
                </div>
                <h2 class="mt-6 text-2xl font-bold leading-snug">
                    Selamat Datang di Portal Akademi Keperawatan Nusantara
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-teal-100">
                    Kelola jadwal pelatihan, uji sertifikasi klinis, dan informasi akademik secara terpusat untuk Admin dan Editor.
                </p>
            </div>

            <div class="mt-8 rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-200">Akses Peran</p>
                <p class="mt-1 text-sm text-white">
                    Admin memiliki akses penuh ke seluruh modul & manajemen pengguna. Editor mengelola jadwal pelatihan & sertifikasi.
                </p>
            </div>
        </div>

        {{-- Panel Kanan (Form Login) --}}
        <div class="p-8 sm:p-10">
            <div class="mb-6">
                <div class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700 md:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3zm0 2c-3.314 0-6 2.015-6 4.5V19h12v-1.5c0-2.485-2.686-4.5-6-4.5z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Masuk ke Akun</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Gunakan email dan password yang terdaftar sebagai Admin atau Editor.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86l-7.1 12.3A2 2 0 004.92 19h14.16a2 2 0 001.73-2.84l-7.1-12.3a2 2 0 00-3.42 0z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5" x-data="{ showPassword: false }">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Alamat Email</label>
                    <div class="relative">
                        <input
                            id="email"
                            x-ref="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="admin@akper.ac.id"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-teal-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                    </div>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                    <div class="relative">
                        <input
                            id="password"
                            x-ref="password"
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-2.5 pr-16 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-teal-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center px-3.5 text-xs font-medium text-slate-500 hover:text-teal-700"
                        >
                            <span x-text="showPassword ? 'Sembunyi' : 'Lihat'"></span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input
                            type="checkbox"
                            name="remember"
                            class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-600"
                        >
                        Ingat saya
                    </label>
                    <a href="{{ route('home') }}" class="text-xs font-medium text-teal-700 hover:text-teal-800 hover:underline">
                        ← Kembali ke Beranda
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 active:scale-[0.99]"
                >
                    Masuk
                </button>
            </form>

            <div class="mt-4 flex flex-wrap gap-2 text-xs">
                <button
                    type="button"
                    @click="$refs.email.value = 'admin@akper.ac.id'; $refs.password.focus()"
                    class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-medium text-slate-700 hover:bg-slate-100"
                >
                    Isi Email Admin
                </button>
                <button
                    type="button"
                    @click="$refs.email.value = 'editor@akper.ac.id'; $refs.password.focus()"
                    class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-medium text-slate-700 hover:bg-slate-100"
                >
                    Isi Email Editor
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
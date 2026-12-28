@extends('layouts.public')

@section('title', $training->title)

@section('content')
<article class="rounded-2xl border border-slate-200 bg-white p-6">
    <div class="flex items-center gap-2 text-xs">
        <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium text-slate-700">{{ $training->category }}</span>
        <span class="rounded-md bg-emerald-100 px-2.5 py-1 font-semibold text-emerald-800">{{ $training->status }}</span>
    </div>
    <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $training->title }}</h1>
    <p class="mt-2 text-sm text-slate-600">{{ $training->schedule_date }} &middot; {{ $training->location }}</p>
    <p class="mt-1 text-xs text-slate-500">Kuota: {{ $training->quota }}</p>
    @if ($training->poster_path)
        <img src="{{ Storage::disk('supabase')->url($training->poster_path) }}" alt="{{ $training->title }}" class="mt-4 max-h-96 rounded-xl object-cover">
    @endif
    @if ($training->description)
        <div class="mt-4 text-sm text-slate-700">{{ $training->description }}</div>
    @endif
</article>
@endsection
@extends('layouts.auth')

@section('title', '404 — Halaman Tidak Ditemukan')

@section('content')
<div class="min-h-screen flex items-center justify-center px-6">
    <div class="text-center max-w-sm">
        <div class="w-20 h-20 bg-indigo-50 border border-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="material-symbols-outlined text-indigo-400 text-[40px]">search_off</span>
        </div>
        <h1 class="text-6xl font-bold text-slate-200 mb-2">404</h1>
        <h2 class="text-xl font-semibold text-slate-800 mb-2">Halaman Tidak Ditemukan</h2>
        <p class="text-sm text-slate-500 mb-6">
            Halaman yang Anda cari tidak ada atau telah dipindahkan.
        </p>
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary rounded-lg hover:bg-primary-dark transition-colors">
            <span class="material-symbols-outlined text-[16px]">home</span>
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection

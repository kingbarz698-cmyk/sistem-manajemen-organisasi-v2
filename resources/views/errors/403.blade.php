@extends('layouts.auth')

@section('title', '403 — Akses Ditolak')

@section('content')
<div class="min-h-screen flex items-center justify-center px-6">
    <div class="text-center max-w-sm">
        <div class="w-20 h-20 bg-red-50 border border-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="material-symbols-outlined text-red-500 text-[40px]">lock</span>
        </div>
        <h1 class="text-6xl font-bold text-slate-200 mb-2">403</h1>
        <h2 class="text-xl font-semibold text-slate-800 mb-2">Akses Ditolak</h2>
        <p class="text-sm text-slate-500 mb-6">
            {{ $message ?? 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}
        </p>
        <div class="flex gap-3 justify-center">
            <a href="{{ url()->previous() }}"
               class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                Kembali
            </a>
            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 text-sm font-semibold text-white bg-primary rounded-lg hover:bg-primary-dark transition-colors">
                Dashboard
            </a>
        </div>
    </div>
</div>
@endsection

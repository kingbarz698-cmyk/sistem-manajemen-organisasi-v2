@extends('layouts.app')

@section('title', 'Dashboard Pengurus')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="flex items-end justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Dashboard Pengurus</h2>
        <p class="text-sm text-slate-500 mt-0.5">Kelola kegiatan yang Anda buat.</p>
    </div>
    <div class="flex flex-col sm:flex-row sm:items-center gap-2">
        <a href="{{ route('kegiatan.index') }}"
           class="flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-700 text-sm font-semibold rounded-lg hover:bg-slate-200 transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">event</span>
            Kelola Kegiatan
        </a>
        <a href="{{ route('tugas.index') }}"
           class="flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-700 text-sm font-semibold rounded-lg hover:bg-slate-200 transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">assignment</span>
            Kelola Tugas
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @php
    $cards = [
        ['Total Kegiatan Saya', $stats['total_kegiatan'], 'event', 'indigo'],
        ['Kegiatan Aktif', $stats['kegiatan_aktif'], 'event_available', 'green'],
        ['Total Absensi', $stats['total_absensi'], 'how_to_reg', 'violet'],
        ['Pending Tugas', $stats['pending_tugas'], 'assignment', 'amber'],
    ];
    @endphp
    @foreach($cards as [$label, $value, $icon, $color])
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4 hover:shadow-md transition-shadow">
        <div class="p-2 bg-{{ $color }}-50 rounded-lg w-fit mb-3">
            <span class="material-symbols-outlined text-{{ $color }}-600 text-[20px]">{{ $icon }}</span>
        </div>
        <p class="text-2xl font-bold text-slate-900">{{ $value }}</p>
        <p class="text-xs text-slate-500 mt-0.5">{{ $label }}</p>
    </div>
    @endforeach
</div>

{{-- Kegiatan Saya --}}
<div class="bg-white rounded-lg border border-slate-200 shadow-sm">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
        <h3 class="text-sm font-semibold text-slate-900">Kegiatan Saya</h3>
        <a href="{{ route('kegiatan.index') }}" class="text-xs text-primary hover:underline">Lihat semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Kegiatan</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Tanggal</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-right px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Kehadiran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($kegiatanSaya->take(8) as $kegiatan)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-5 py-3">
                        <a href="{{ route('kegiatan.show', $kegiatan) }}"
                           class="font-medium text-slate-900 hover:text-primary">
                            {{ $kegiatan->judul }}
                        </a>
                    </td>
                    <td class="px-3 py-3 text-slate-500">{{ $kegiatan->tanggal_mulai->format('d M Y') }}</td>
                    <td class="px-3 py-3">
                        @php $c = ['aktif' => 'green', 'draft' => 'gray', 'selesai' => 'blue', 'dibatalkan' => 'red'][$kegiatan->status] ?? 'gray'; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200">
                            {{ $kegiatan->status_label }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <span class="text-sm font-medium text-slate-700">{{ $kegiatan->tingkat_kehadiran }}%</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-10 text-center text-sm text-slate-400">
                        Anda belum membuat kegiatan.
                        <a href="{{ route('kegiatan.create') }}" class="text-primary hover:underline ml-1">Buat sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

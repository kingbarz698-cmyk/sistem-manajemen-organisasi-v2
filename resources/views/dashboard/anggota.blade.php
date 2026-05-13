@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-slate-900">Halo, {{ auth()->user()->name }}!</h2>
    <p class="text-sm text-slate-500 mt-0.5">Pantau kegiatan dan riwayat absensi Anda.</p>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4">
        <div class="p-2 bg-indigo-50 rounded-lg w-fit mb-3">
            <span class="material-symbols-outlined text-indigo-600 text-[20px]">event</span>
        </div>
        <p class="text-2xl font-bold text-slate-900">{{ $stats['kegiatan_aktif'] }}</p>
        <p class="text-xs text-slate-500 mt-0.5">Kegiatan Aktif</p>
    </div>
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4">
        <div class="p-2 bg-green-50 rounded-lg w-fit mb-3">
            <span class="material-symbols-outlined text-green-600 text-[20px]">how_to_reg</span>
        </div>
        <p class="text-2xl font-bold text-slate-900">{{ $stats['total_hadir'] }}</p>
        <p class="text-xs text-slate-500 mt-0.5">Total Hadir</p>
    </div>
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4">
        <div class="p-2 bg-violet-50 rounded-lg w-fit mb-3">
            <span class="material-symbols-outlined text-violet-600 text-[20px]">percent</span>
        </div>
        <p class="text-2xl font-bold text-slate-900">{{ $persentaseHadir }}%</p>
        <p class="text-xs text-slate-500 mt-0.5">Tingkat Kehadiran</p>
    </div>
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4">
        <div class="p-2 bg-amber-50 rounded-lg w-fit mb-3">
            <span class="material-symbols-outlined text-amber-600 text-[20px]">assignment</span>
        </div>
        <p class="text-2xl font-bold text-slate-900">{{ $stats['pending_tugas'] }}</p>
        <p class="text-xs text-slate-500 mt-0.5">Tugas Aktif</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    {{-- Kegiatan Aktif --}}
    <div class="lg:col-span-1 bg-white rounded-lg border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h3 class="text-sm font-semibold text-slate-900">Kegiatan Aktif</h3>
            <a href="{{ route('kegiatan.index') }}" class="text-xs text-primary hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($kegiatanAktif as $kegiatan)
            <a href="{{ route('kegiatan.show', $kegiatan) }}" class="block px-5 py-3 hover:bg-slate-50 transition-colors">
                <p class="text-sm font-medium text-slate-900 line-clamp-2">{{ $kegiatan->judul }}</p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-xs text-slate-400">
                        <span class="material-symbols-outlined text-[12px] align-text-bottom">calendar_month</span>
                        {{ $kegiatan->tanggal_mulai->format('d M Y') }}
                    </span>
                </div>
            </a>
            @empty
            <div class="px-5 py-8 text-center text-sm text-slate-400">
                Belum ada kegiatan aktif.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Tugas Aktif --}}
    <div class="lg:col-span-1 bg-white rounded-lg border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h3 class="text-sm font-semibold text-slate-900">Tugas Aktif Saya</h3>
            <a href="{{ route('tugas.index') }}" class="text-xs text-primary hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($tugasAktif as $tugas)
            <div class="px-5 py-3">
                <p class="text-sm font-medium text-slate-900 line-clamp-2">{{ $tugas->judul }}</p>
                <div class="flex items-center gap-2 mt-1 flex-wrap">
                    @if($tugas->kegiatan)
                    <span class="text-xs text-slate-400">{{ $tugas->kegiatan->judul }}</span>
                    @endif
                    @if($tugas->deadline)
                    <span class="text-xs {{ $tugas->deadline->isPast() ? 'text-red-600' : 'text-amber-600' }}">
                        {{ $tugas->deadline->format('d M Y') }}
                    </span>
                    @endif
                </div>
                <span class="inline-flex mt-2 px-2 py-0.5 rounded text-xs font-medium bg-{{ ['pending' => 'amber', 'in_progress' => 'blue'][$tugas->status] ?? 'gray' }}-50 text-{{ ['pending' => 'amber', 'in_progress' => 'blue'][$tugas->status] ?? 'gray' }}-700 border border-{{ ['pending' => 'amber', 'in_progress' => 'blue'][$tugas->status] ?? 'gray' }}-200">
                    {{ $tugas->status_label }}
                </span>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-sm text-slate-400">
                Belum ada tugas aktif.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Riwayat Absensi --}}
    <div class="lg:col-span-1 bg-white rounded-lg border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h3 class="text-sm font-semibold text-slate-900">Riwayat Absensi</h3>
            <a href="{{ route('absensi.riwayat') }}" class="text-xs text-primary hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($riwayatAbsensi as $absensi)
            <div class="flex items-center gap-3 px-5 py-3">
                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-slate-500 text-[16px]">event</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-900 truncate">{{ $absensi->kegiatan?->judul }}</p>
                    <p class="text-xs text-slate-400">{{ $absensi->waktu_absen->format('d M Y H:i') }}</p>
                </div>
                @php $c = ['hadir' => 'green', 'terlambat' => 'amber', 'tidak_hadir' => 'red'][$absensi->status] ?? 'gray'; @endphp
                <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200 flex-shrink-0">
                    {{ $absensi->status_label }}
                </span>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-sm text-slate-400">
                Belum ada riwayat absensi.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

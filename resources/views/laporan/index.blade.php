@extends('layouts.app')

@section('title', 'Laporan Absensi')
@section('breadcrumb', 'Laporan')

@section('content')
<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Laporan Absensi</h2>
        <p class="text-sm text-slate-500 mt-0.5">Analisis dan ekspor data kehadiran.</p>
    </div>
    <div class="flex flex-col sm:flex-row sm:items-center gap-2">
        <a href="{{ route('laporan.export', request()->query()) }}"
           class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">download</span>
            Export Excel
        </a>
        <a href="{{ route('laporan.export-pdf', request()->query()) }}"
           class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
            Export PDF
        </a>
    </div>
</div>

{{-- Filter --}}
<div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4 mb-5">
    <form method="GET" action="{{ route('laporan.index') }}" class="space-y-3">
        <div class="flex flex-wrap gap-3 items-end">
            {{-- Kegiatan --}}
            <div class="flex-1 min-w-48">
                <label class="block text-xs font-medium text-slate-600 mb-1.5">Kegiatan</label>
                <select name="kegiatan_id" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">Semua Kegiatan</option>
                    @foreach($kegiatan as $k)
                    <option value="{{ $k->id }}" {{ ($filters['kegiatan_id'] ?? '') == $k->id ? 'selected' : '' }}>
                        {{ $k->judul }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Anggota (admin only) --}}
            @if(auth()->user()->isAdmin())
            <div class="min-w-44">
                <label class="block text-xs font-medium text-slate-600 mb-1.5">Anggota</label>
                <select name="user_id" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">Semua Anggota</option>
                    @foreach($anggota as $a)
                    <option value="{{ $a->id }}" {{ ($filters['user_id'] ?? '') == $a->id ? 'selected' : '' }}>
                        {{ $a->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            @endif

            {{-- Status --}}
            <div class="min-w-32">
                <label class="block text-xs font-medium text-slate-600 mb-1.5">Status</label>
                <select name="status" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">Semua</option>
                    <option value="hadir" {{ ($filters['status'] ?? '') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="terlambat" {{ ($filters['status'] ?? '') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="tidak_hadir" {{ ($filters['status'] ?? '') === 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                </select>
            </div>

            {{-- Range tanggal --}}
            <div class="min-w-36">
                <label class="block text-xs font-medium text-slate-600 mb-1.5">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}"
                       class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <div class="min-w-36">
                <label class="block text-xs font-medium text-slate-600 mb-1.5">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}"
                       class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition-colors">
                    Terapkan Filter
                </button>
                @if(array_filter($filters))
                <a href="{{ route('laporan.index') }}" class="px-4 py-2 bg-slate-100 text-slate-600 text-sm font-medium rounded-lg hover:bg-slate-200 transition-colors">
                    Reset
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-5">
    @php
    $summaryCards = [
        ['Total Data', $summary['total'], 'database', 'slate'],
        ['Hadir', $summary['hadir'], 'check_circle', 'green'],
        ['Terlambat', $summary['terlambat'], 'schedule', 'amber'],
        ['Tidak Hadir', $summary['tidak_hadir'], 'cancel', 'red'],
        ['Tingkat Hadir', $summary['persentase'] . '%', 'trending_up', 'indigo'],
    ];
    @endphp
    @foreach($summaryCards as [$label, $value, $icon, $color])
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-4 py-4">
        <div class="flex items-center gap-2 mb-2">
            <span class="material-symbols-outlined text-{{ $color }}-500 text-[18px]">{{ $icon }}</span>
            <span class="text-xs text-slate-500">{{ $label }}</span>
        </div>
        <p class="text-2xl font-bold text-slate-900">{{ $value }}</p>
    </div>
    @endforeach
</div>

{{-- Table --}}
<div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-slate-900">Detail Absensi</h3>
        <span class="text-xs text-slate-400">{{ $absensi->total() }} entri</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[640px]">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Peserta</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Kegiatan</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Waktu Absen</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Metode</th>
                    <th class="text-right px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Jarak</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($absensi as $item)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-2.5">
                            <img src="{{ $item->user?->avatar_url }}" alt=""
                                 class="w-7 h-7 rounded-full object-cover border border-slate-200 flex-shrink-0">
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-slate-900 truncate">{{ $item->user?->name }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ $item->user?->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-3.5">
                        <p class="text-xs text-slate-700 line-clamp-1">{{ $item->kegiatan?->judul }}</p>
                        <p class="text-[11px] text-slate-400">{{ $item->kegiatan?->tanggal_mulai?->format('d M Y') }}</p>
                    </td>
                    <td class="px-3 py-3.5">
                        <p class="text-xs text-slate-700">{{ $item->waktu_absen->format('d M Y') }}</p>
                        <p class="text-[11px] text-slate-400">{{ $item->waktu_absen->format('H:i:s') }}</p>
                    </td>
                    <td class="px-3 py-3.5">
                        @php $c = ['hadir' => 'green', 'terlambat' => 'amber', 'tidak_hadir' => 'red'][$item->status] ?? 'gray'; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200">
                            {{ $item->status_label }}
                        </span>
                    </td>
                    <td class="px-3 py-3.5">
                        <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                            <span class="material-symbols-outlined text-[13px]">{{ $item->metode === 'qr' ? 'qr_code' : 'keyboard' }}</span>
                            {{ strtoupper($item->metode) }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right text-xs text-slate-400">
                        {{ $item->jarak_meter ? $item->jarak_meter . 'm' : '—' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center">
                        <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">assessment</span>
                        <p class="text-sm text-slate-400">Tidak ada data absensi sesuai filter.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($absensi->hasPages())
    <div class="px-5 py-4 border-t border-slate-100">
        {{ $absensi->links() }}
    </div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Dashboard')

@section('content')
{{-- Page Header --}}
<div class="flex items-end justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Ikhtisar Kegiatan</h2>
        <p class="text-sm text-slate-500 mt-0.5">Data real-time keterlibatan dan kehadiran anggota.</p>
    </div>
    <div class="flex flex-col sm:flex-row sm:items-center gap-2">
        @can('admin')
        <a href="{{ route('kegiatan.index') }}"
           class="flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-700 text-sm font-semibold rounded-lg hover:bg-slate-200 transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">event</span>
            Kelola Kegiatan
        </a>
        @endcan
        <a href="{{ route('tugas.index') }}"
           class="flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-700 text-sm font-semibold rounded-lg hover:bg-slate-200 transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">assignment</span>
            Kelola Tugas
        </a>
    </div>
</div>

{{-- KPI Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @php
    $statCards = [
        ['Kegiatan Bulan Ini', $stats['total_kegiatan'], 'event', 'indigo', 'Kegiatan aktif'],
        ['Total Anggota', $stats['total_anggota'], 'groups', 'violet', 'Anggota aktif'],
        ['Tingkat Kehadiran', $stats['tingkat_kehadiran'] . '%', 'trending_up', 'emerald', 'Bulan ini'],
        ['Kegiatan Hari Ini', $stats['kegiatan_hari_ini'], 'today', 'amber', 'Sedang berlangsung'],
    ];
    @endphp

    @foreach($statCards as [$label, $value, $icon, $color, $sub])
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between mb-3">
            <div class="p-2 bg-{{ $color }}-50 rounded-lg">
                <span class="material-symbols-outlined text-{{ $color }}-600 text-[20px]">{{ $icon }}</span>
            </div>
        </div>
        <p class="text-2xl font-bold text-slate-900">{{ $value }}</p>
        <p class="text-xs text-slate-500 mt-0.5">{{ $label }}</p>
        <p class="text-[11px] text-slate-400 mt-1">{{ $sub }}</p>
    </div>
    @endforeach
</div>

{{-- Charts Row --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    {{-- Line Chart: Kehadiran 7 Hari --}}
    <div class="lg:col-span-2 bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-semibold text-slate-900">Tren Kehadiran</h3>
                <p class="text-xs text-slate-400">7 hari terakhir</p>
            </div>
        </div>
        <div class="h-52">
            <canvas id="chartKehadiran"></canvas>
        </div>
    </div>

    {{-- Doughnut: Status Kegiatan --}}
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4">
        <div class="mb-4">
            <h3 class="text-sm font-semibold text-slate-900">Status Kegiatan</h3>
            <p class="text-xs text-slate-400">Distribusi keseluruhan</p>
        </div>
        <div class="h-36 flex items-center justify-center">
            <canvas id="chartStatus"></canvas>
        </div>
        <div class="mt-4 space-y-1.5">
            @foreach([
                ['Aktif', $chartStatusKegiatan['aktif'], '#16a34a'],
                ['Draft', $chartStatusKegiatan['draft'], '#6b7280'],
                ['Selesai', $chartStatusKegiatan['selesai'], '#2563eb'],
                ['Dibatalkan', $chartStatusKegiatan['dibatalkan'], '#dc2626'],
            ] as [$label, $count, $color])
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full" style="background: {{ $color }}"></div>
                    <span class="text-slate-600">{{ $label }}</span>
                </div>
                <span class="font-medium text-slate-900">{{ $count }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Tables Row --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    {{-- Kegiatan Terbaru --}}
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h3 class="text-sm font-semibold text-slate-900">Kegiatan Terbaru</h3>
            <a href="{{ route('kegiatan.index') }}" class="text-xs text-primary hover:underline">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="text-left px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Kegiatan</th>
                        <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="text-right px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Absensi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($kegiatanTerbaru as $kegiatan)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-5 py-3">
                            <a href="{{ route('kegiatan.show', $kegiatan) }}"
                               class="font-medium text-slate-900 hover:text-primary transition-colors line-clamp-1">
                                {{ $kegiatan->judul }}
                            </a>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $kegiatan->tanggal_mulai->format('d M Y') }}</p>
                        </td>
                        <td class="px-3 py-3">
                            @php
                            $colors = ['aktif' => 'green', 'draft' => 'gray', 'selesai' => 'blue', 'dibatalkan' => 'red'];
                            $c = $colors[$kegiatan->status] ?? 'gray';
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200">
                                {{ $kegiatan->status_label }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <span class="text-sm font-medium text-slate-700">{{ $kegiatan->absensi_count }}</span>
                            <span class="text-xs text-slate-400"> orang</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-sm text-slate-400">
                            Belum ada kegiatan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Absensi Terbaru --}}
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h3 class="text-sm font-semibold text-slate-900">Absensi Terbaru</h3>
            <a href="{{ route('absensi.riwayat') }}" class="text-xs text-primary hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($absensiTerbaru as $absensi)
            <div class="flex items-center gap-3 px-5 py-3">
                <img src="{{ $absensi->user?->avatar_url }}"
                     alt="{{ $absensi->user?->name }}"
                     class="w-8 h-8 rounded-full object-cover border border-slate-200 flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-900 truncate">{{ $absensi->user?->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ $absensi->kegiatan?->judul }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    @php $c = ['hadir' => 'green', 'terlambat' => 'amber', 'tidak_hadir' => 'red'][$absensi->status] ?? 'gray'; @endphp
                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200">
                        {{ $absensi->status_label }}
                    </span>
                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $absensi->waktu_absen->diffForHumans() }}</p>
                </div>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-sm text-slate-400">Belum ada absensi.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartData = @json($chartKehadiran);
    const statusData = @json($chartStatusKegiatan);

    // Line chart kehadiran
    new Chart(document.getElementById('chartKehadiran'), {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [
                {
                    label: 'Hadir',
                    data: chartData.hadir,
                    borderColor: '#16a34a',
                    backgroundColor: 'rgba(22, 163, 74, 0.08)',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: '#16a34a',
                    fill: true,
                    tension: 0.4,
                },
                {
                    label: 'Tidak Hadir',
                    data: chartData.tidakHadir,
                    borderColor: '#dc2626',
                    backgroundColor: 'rgba(220, 38, 38, 0.05)',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: '#dc2626',
                    fill: true,
                    tension: 0.4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { font: { size: 11, family: 'Inter' }, boxWidth: 10 } },
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { stepSize: 1, font: { size: 11 } } },
            }
        }
    });

    // Doughnut status kegiatan
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Draft', 'Selesai', 'Dibatalkan'],
            datasets: [{
                data: [statusData.aktif, statusData.draft, statusData.selesai, statusData.dibatalkan],
                backgroundColor: ['#16a34a', '#9ca3af', '#2563eb', '#dc2626'],
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: { legend: { display: false } }
        }
    });
});
</script>
@endpush

@extends('layouts.app')

@section('title', 'Riwayat Absensi')
@section('breadcrumb', 'Riwayat Absensi')

@section('content')
<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Riwayat Absensi</h2>
        <p class="text-sm text-slate-500 mt-0.5">{{ $absensi->total() }} data absensi ditemukan</p>
    </div>
    @if(auth()->user()->hasRole('admin', 'pengurus'))
    <a href="{{ route('laporan.index') }}"
       class="flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-primary border border-primary rounded-lg hover:bg-primary-light transition-colors">
        <span class="material-symbols-outlined text-[16px]">assessment</span>
        Buka Laporan
    </a>
    @endif
</div>

{{-- Filter --}}
<div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4 mb-4">
    <form method="GET" action="{{ route('absensi.riwayat') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-40">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Kegiatan</label>
            <select name="kegiatan_id"
                    class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                <option value="">Semua Kegiatan</option>
                @foreach($kegiatan as $k)
                <option value="{{ $k->id }}" {{ request('kegiatan_id') == $k->id ? 'selected' : '' }}>
                    {{ $k->judul }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="min-w-32">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Status</label>
            <select name="status"
                    class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                <option value="">Semua Status</option>
                <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                <option value="tidak_hadir" {{ request('status') === 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['kegiatan_id', 'status']))
            <a href="{{ route('absensi.riwayat') }}" class="px-4 py-2 bg-slate-100 text-slate-600 text-sm font-medium rounded-lg hover:bg-slate-200 transition-colors">
                Reset
            </a>
            @endif
        </div>
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    @if(auth()->user()->hasRole('admin', 'pengurus'))
                    <th class="text-left px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Peserta</th>
                    @endif
                    <th class="text-left px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider {{ auth()->user()->isAnggota() ? '' : 'px-3' }}">Kegiatan</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden sm:table-cell">Waktu</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden md:table-cell">Metode</th>
                    <th class="text-right px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden lg:table-cell">Jarak</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($absensi as $item)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    @if(auth()->user()->hasRole('admin', 'pengurus'))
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
                    @endif
                    <td class="px-{{ auth()->user()->isAnggota() ? '5' : '3' }} py-3.5">
                        <p class="text-sm font-medium text-slate-900 line-clamp-1">{{ $item->kegiatan?->judul }}</p>
                        <p class="text-xs text-slate-400">{{ $item->kegiatan?->lokasi_nama }}</p>
                    </td>
                    <td class="px-3 py-3.5 hidden sm:table-cell">
                        <p class="text-xs text-slate-700">{{ $item->waktu_absen->format('d M Y') }}</p>
                        <p class="text-[11px] text-slate-400">{{ $item->waktu_absen->format('H:i') }}</p>
                    </td>
                    <td class="px-3 py-3.5">
                        @php $c = ['hadir' => 'green', 'terlambat' => 'amber', 'tidak_hadir' => 'red'][$item->status] ?? 'gray'; @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200">
                            {{ $item->status_label }}
                        </span>
                    </td>
                    <td class="px-3 py-3.5 hidden md:table-cell">
                        <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                            <span class="material-symbols-outlined text-[13px]">{{ $item->metode === 'qr' ? 'qr_code' : 'keyboard' }}</span>
                            {{ strtoupper($item->metode) }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right text-xs text-slate-400 hidden lg:table-cell">
                        {{ $item->jarak_meter ? $item->jarak_meter . 'm' : '—' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center">
                        <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">how_to_reg</span>
                        <p class="text-sm text-slate-400">Tidak ada riwayat absensi.</p>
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

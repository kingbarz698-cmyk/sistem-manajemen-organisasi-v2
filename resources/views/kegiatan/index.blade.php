@extends('layouts.app')

@section('title', 'Daftar Kegiatan')
@section('breadcrumb', 'Kegiatan')

@section('content')
{{-- Header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Manajemen Kegiatan</h2>
        <p class="text-sm text-slate-500 mt-0.5">{{ $kegiatan->total() }} kegiatan ditemukan</p>
    </div>
    @auth
    @if(auth()->user()->hasRole('admin', 'pengurus'))
    <a href="{{ route('kegiatan.create') }}"
       class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-dark transition-colors shadow-sm">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Buat Kegiatan
    </a>
    @endif
    @endauth
</div>

{{-- Filter Bar --}}
<div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4 mb-4">
    <form method="GET" action="{{ route('kegiatan.index') }}" class="flex flex-wrap gap-3 items-end">
        {{-- Search --}}
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Cari</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Nama atau lokasi kegiatan..."
                       class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
        </div>

        {{-- Status --}}
        <div class="min-w-36">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Status</label>
            <select name="status"
                    class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                <option value="">Semua Status</option>
                @foreach(['draft' => 'Draft', 'aktif' => 'Aktif', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $val => $label)
                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal --}}
        <div class="min-w-36">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Tanggal</label>
            <input type="date"
                   name="tanggal"
                   value="{{ request('tanggal') }}"
                   class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
        </div>

        <div class="flex gap-2">
            <button type="submit"
                    class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'tanggal']))
            <a href="{{ route('kegiatan.index') }}"
               class="px-4 py-2 bg-slate-100 text-slate-600 text-sm font-medium rounded-lg hover:bg-slate-200 transition-colors">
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
                    <th class="text-left px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Kegiatan</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden md:table-cell">Lokasi</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden lg:table-cell">Tanggal</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-right px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden lg:table-cell">Peserta</th>
                    <th class="text-right px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($kegiatan as $item)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-5 py-3.5">
                        <div>
                            <a href="{{ route('kegiatan.show', $item) }}"
                               class="font-medium text-slate-900 hover:text-primary transition-colors">
                                {{ $item->judul }}
                            </a>
                            <p class="text-xs text-slate-400 mt-0.5">Penanggung Jawab: {{ $item->assignedTo?->name ?? 'Belum ditentukan' }}</p>
                        </div>
                    </td>
                    <td class="px-3 py-3.5 hidden md:table-cell">
                        <div class="flex items-center gap-1.5 text-slate-500">
                            <span class="material-symbols-outlined text-[14px]">location_on</span>
                            <span class="text-xs truncate max-w-32">{{ $item->lokasi_nama }}</span>
                        </div>
                    </td>
                    <td class="px-3 py-3.5 text-slate-500 hidden lg:table-cell">
                        <p class="text-xs">{{ $item->tanggal_mulai->format('d M Y') }}</p>
                        <p class="text-[11px] text-slate-400">{{ $item->waktu_mulai }} – {{ $item->waktu_selesai }}</p>
                    </td>
                    <td class="px-3 py-3.5">
                        @php $c = ['aktif' => 'green', 'draft' => 'gray', 'selesai' => 'blue', 'dibatalkan' => 'red'][$item->status] ?? 'gray'; @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200">
                            {{ $item->status_label }}
                        </span>
                    </td>
                    <td class="px-3 py-3.5 text-right hidden lg:table-cell">
                        <span class="text-sm font-medium text-slate-700">{{ $item->absensi_count }}</span>
                        <span class="text-xs text-slate-400"> hadir</span>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('kegiatan.show', $item) }}"
                               class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-md transition-colors"
                               title="Detail">
                                <span class="material-symbols-outlined text-[16px]">visibility</span>
                            </a>
                            @if(auth()->user()->hasRole('admin') || $item->created_by === auth()->id())
                            <a href="{{ route('kegiatan.edit', $item) }}"
                               class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-md transition-colors"
                               title="Edit">
                                <span class="material-symbols-outlined text-[16px]">edit</span>
                            </a>
                            <form method="POST"
                                  action="{{ route('kegiatan.destroy', $item) }}"
                                  data-confirm-delete="{{ $item->judul }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors"
                                        title="Hapus">
                                    <span class="material-symbols-outlined text-[16px]">delete</span>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center">
                        <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">event_busy</span>
                        <p class="text-sm text-slate-400">Tidak ada kegiatan ditemukan.</p>
                        @if(auth()->user()->hasRole('admin', 'pengurus'))
                        <a href="{{ route('kegiatan.create') }}" class="text-sm text-primary hover:underline mt-1 inline-block">
                            Buat kegiatan pertama
                        </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($kegiatan->hasPages())
    <div class="px-5 py-4 border-t border-slate-100">
        {{ $kegiatan->links() }}
    </div>
    @endif
</div>
@endsection

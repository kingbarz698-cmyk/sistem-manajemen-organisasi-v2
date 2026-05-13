@extends('layouts.app')

@section('title', $kegiatan->judul)
@section('breadcrumb', 'Kegiatan / Detail')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    #map-readonly { height: 240px; border-radius: 0.5rem; z-index: 1; }
</style>
@endpush

@section('content')
<div class="max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-5 gap-4">
        <div class="flex items-start gap-3">
            <a href="{{ route('kegiatan.index') }}"
               class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-md transition-colors mt-0.5">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-xl font-bold text-slate-900">{{ $kegiatan->judul }}</h2>
                    @php $c = ['aktif' => 'green', 'draft' => 'gray', 'selesai' => 'blue', 'dibatalkan' => 'red'][$kegiatan->status] ?? 'gray'; @endphp
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200">
                        {{ $kegiatan->status_label }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-1">Dibuat oleh {{ $kegiatan->creator?->name }}</p>
            </div>
        </div>
        @if(auth()->user()->hasRole('admin') || $kegiatan->created_by === auth()->id())
        <div class="flex items-center gap-2 flex-shrink-0">
            <a href="{{ route('kegiatan.edit', $kegiatan) }}"
               class="flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                <span class="material-symbols-outlined text-[16px]">edit</span>
                Edit
            </a>
            <form method="POST" action="{{ route('kegiatan.destroy', $kegiatan) }}"
                  data-confirm-delete="{{ $kegiatan->judul }}">
                @csrf @method('DELETE')
                <button type="submit"
                        class="flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">delete</span>
                    Hapus
                </button>
            </form>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Left: Detail info --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Info Card --}}
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
                <h3 class="text-sm font-semibold text-slate-900 mb-4">Informasi Kegiatan</h3>
                @if($kegiatan->deskripsi)
                <p class="text-sm text-slate-600 leading-relaxed mb-4">{{ $kegiatan->deskripsi }}</p>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach([
                        ['calendar_month', 'Tanggal', $kegiatan->tanggal_mulai->format('d M Y') . ' – ' . $kegiatan->tanggal_selesai->format('d M Y')],
                        ['schedule', 'Waktu', $kegiatan->waktu_mulai . ' – ' . $kegiatan->waktu_selesai . ' WIB'],
                        ['location_on', 'Lokasi', $kegiatan->lokasi_nama],
                        ['radar', 'Radius Absensi', $kegiatan->radius_meter . ' meter'],
                        ['group', 'Maks. Peserta', $kegiatan->max_peserta ? $kegiatan->max_peserta . ' orang' : 'Tidak terbatas'],
                        ['person', 'Penanggung Jawab', $kegiatan->assignedTo?->name ?? 'Belum ditentukan'],
                        ['person_add', 'Dibuat Oleh', $kegiatan->creator?->name ?? '-'],
                    ] as [$icon, $label, $value])
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-slate-400 text-[18px] mt-0.5">{{ $icon }}</span>
                        <div>
                            <p class="text-xs text-slate-400">{{ $label }}</p>
                            <p class="text-sm font-medium text-slate-800 mt-0.5">{{ $value }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Statistik Absensi --}}
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
                <h3 class="text-sm font-semibold text-slate-900 mb-4">Statistik Absensi</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
                    @foreach([
                        ['Total Absensi', $statistik['total_absensi'], 'slate'],
                        ['Hadir', $statistik['hadir'], 'green'],
                        ['Terlambat', $statistik['terlambat'], 'amber'],
                        ['Tidak Hadir', $statistik['tidak_hadir'], 'red'],
                    ] as [$label, $count, $color])
                    <div class="bg-{{ $color }}-50 border border-{{ $color }}-100 rounded-lg px-4 py-3 text-center">
                        <p class="text-xl font-bold text-{{ $color }}-700">{{ $count }}</p>
                        <p class="text-xs text-{{ $color }}-500 mt-0.5">{{ $label }}</p>
                    </div>
                    @endforeach
                </div>
                {{-- Progress bar kehadiran --}}
                <div>
                    <div class="flex justify-between text-xs text-slate-500 mb-1">
                        <span>Tingkat Kehadiran</span>
                        <span class="font-semibold text-slate-700">{{ $statistik['tingkat_hadir'] }}%</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 rounded-full transition-all"
                             style="width: {{ $statistik['tingkat_hadir'] }}%"></div>
                    </div>
                </div>
            </div>

            {{-- Peta Lokasi --}}
            @if($kegiatan->lokasi_lat && $kegiatan->lokasi_lng)
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Peta Lokasi</h3>
                <div id="map-readonly" class="border border-slate-200"></div>
            </div>
            @endif

            {{-- Daftar Peserta --}}
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Daftar Hadir</h3>
                    @if(auth()->user()->hasRole('admin', 'pengurus'))
                    <a href="{{ route('laporan.index', ['kegiatan_id' => $kegiatan->id]) }}"
                       class="flex items-center gap-1 text-xs text-primary hover:underline">
                        <span class="material-symbols-outlined text-[14px]">download</span>
                        Export
                    </a>
                    @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="text-left px-6 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Nama</th>
                                <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden sm:table-cell">Waktu</th>
                                <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="text-right px-6 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden md:table-cell">Jarak</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($kegiatan->absensi as $abs)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <img src="{{ $abs->user?->avatar_url }}" alt="" class="w-7 h-7 rounded-full object-cover border border-slate-200">
                                        <div>
                                            <p class="font-medium text-slate-900 text-xs">{{ $abs->user?->name }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $abs->user?->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-500 hidden sm:table-cell">
                                    {{ $abs->waktu_absen->format('H:i') }}
                                </td>
                                <td class="px-3 py-3">
                                    @php $c = ['hadir' => 'green', 'terlambat' => 'amber', 'tidak_hadir' => 'red'][$abs->status] ?? 'gray'; @endphp
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200">
                                        {{ $abs->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right text-xs text-slate-400 hidden md:table-cell">
                                    {{ $abs->jarak_meter ? $abs->jarak_meter . 'm' : '—' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-400">Belum ada absensi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right: QR Code --}}
        <div class="space-y-5">
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5 text-center">
                <h3 class="text-sm font-semibold text-slate-900 mb-4">QR Code Absensi</h3>
                @if($kegiatan->qr_image_path)
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 mb-4 inline-block">
                    <img src="{{ asset('storage/' . $kegiatan->qr_image_path) }}"
                         alt="QR Code {{ $kegiatan->judul }}"
                         class="w-44 h-44 mx-auto"
                         onerror="this.style.display='none'; document.getElementById('qr-fallback').style.display='flex'">
                    <div id="qr-fallback" style="display:none"
                         class="w-44 h-44 mx-auto flex items-center justify-center bg-slate-100 rounded">
                        <div class="text-center">
                            <span class="material-symbols-outlined text-4xl text-slate-400">qr_code</span>
                            <p class="text-xs text-slate-400 mt-1">QR tidak tersedia</p>
                        </div>
                    </div>
                </div>
                <a href="{{ asset('storage/' . $kegiatan->qr_image_path) }}"
                   download="qr-{{ $kegiatan->judul }}.svg"
                   class="flex items-center justify-center gap-2 w-full px-4 py-2 text-sm font-medium text-primary border border-primary rounded-lg hover:bg-primary-light transition-colors">
                    <span class="material-symbols-outlined text-[16px]">download</span>
                    Download QR
                </a>
                @else
                <div class="py-6">
                    <span class="material-symbols-outlined text-4xl text-slate-300">qr_code_2</span>
                    <p class="text-xs text-slate-400 mt-2">QR belum di-generate</p>
                </div>
                @endif

                <div class="mt-4 pt-4 border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-slate-400 mb-2">Token Lengkap</p>
                            <div class="text-[11px] text-slate-600 bg-slate-50 px-3 py-2 rounded-lg font-mono break-words">
                                {{ $kegiatan->qr_token }}
                            </div>
                        </div>
                        <button type="button"
                                onclick="copyToken()"
                                class="flex-shrink-0 p-2 text-slate-500 bg-slate-100 rounded-lg hover:bg-slate-200 transition-colors"
                                aria-label="Salin token">
                            <span class="material-symbols-outlined text-[18px]">content_copy</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Scan link untuk share --}}
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
                <h3 class="text-sm font-semibold text-slate-900 mb-3">Link Absensi</h3>
                <div class="bg-slate-50 rounded-lg p-3 flex items-center gap-2">
                    <input type="text"
                           value="{{ route('absensi.scan.form', $kegiatan->qr_token) }}"
                           readonly
                           id="scan-link"
                           class="flex-1 bg-transparent text-xs text-slate-600 font-mono outline-none min-w-0 truncate">
                    <button onclick="copyLink()"
                            class="flex-shrink-0 p-1.5 text-slate-400 hover:text-primary rounded transition-colors">
                        <span class="material-symbols-outlined text-[16px]">content_copy</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($kegiatan->lokasi_lat && $kegiatan->lokasi_lng)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lat = {{ $kegiatan->lokasi_lat }};
    const lng = {{ $kegiatan->lokasi_lng }};
    const r   = {{ $kegiatan->radius_meter }};

    const map = L.map('map-readonly', { zoomControl: true, dragging: true }).setView([lat, lng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap', maxZoom: 19 }).addTo(map);

    const icon = L.divIcon({
        className: '',
        html: `<div style="width:28px;height:28px;background:#3525cd;border:3px solid white;border-radius:50%;box-shadow:0 2px 8px rgba(53,37,205,0.4);"></div>`,
        iconSize: [28, 28], iconAnchor: [14, 14],
    });
    L.marker([lat, lng], { icon }).addTo(map);
    L.circle([lat, lng], { radius: r, color: '#3525cd', fillColor: '#3525cd', fillOpacity: 0.12, weight: 1.5 }).addTo(map);
});
</script>
@endif
<script>
function copyLink() {
    const val = document.getElementById('scan-link').value;
    navigator.clipboard.writeText(val).then(() => {
        Toast.fire({ icon: 'success', title: 'Link disalin!' });
    });
}

function copyToken() {
    const token = @json($kegiatan->qr_token);
    navigator.clipboard.writeText(token).then(() => {
        Toast.fire({ icon: 'success', title: 'Token disalin!' });
    });
}
</script>
@endpush

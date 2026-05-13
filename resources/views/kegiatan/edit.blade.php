@extends('layouts.app')

@section('title', 'Edit Kegiatan')
@section('breadcrumb', 'Kegiatan / Edit')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    #map { height: 320px; border-radius: 0.5rem; z-index: 1; }
    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px; height: 18px;
        border-radius: 50%;
        background: #3525cd;
        cursor: pointer;
    }
    input[type="range"]::-webkit-slider-runnable-track {
        height: 4px; background: #e2e8f0; border-radius: 99px;
    }
    input[type="range"] { -webkit-appearance: none; width: 100%; }
</style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('kegiatan.show', $kegiatan) }}"
           class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-md transition-colors">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-900">Edit Kegiatan</h2>
            <p class="text-sm text-slate-500 truncate max-w-md">{{ $kegiatan->judul }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('kegiatan.update', $kegiatan) }}" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Section 1: Informasi Dasar --}}
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
            <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center">1</span>
                Informasi Dasar
            </h3>

            <div class="space-y-4">
                <div>
                    <label for="judul" class="block text-sm font-medium text-slate-700 mb-1.5">Judul Kegiatan <span class="text-red-500">*</span></label>
                    <input type="text" id="judul" name="judul"
                           value="{{ old('judul', $kegiatan->judul) }}"
                           class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary @error('judul') border-red-300 @enderror">
                    @error('judul')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                              class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm resize-none focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Mulai <span class="text-red-500">*</span></label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                               value="{{ old('tanggal_mulai', $kegiatan->tanggal_mulai->format('Y-m-d')) }}"
                               class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                    <div>
                        <label for="tanggal_selesai" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Selesai <span class="text-red-500">*</span></label>
                        <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                               value="{{ old('tanggal_selesai', $kegiatan->tanggal_selesai->format('Y-m-d')) }}"
                               class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="waktu_mulai" class="block text-sm font-medium text-slate-700 mb-1.5">Waktu Mulai <span class="text-red-500">*</span></label>
                        <input type="time" id="waktu_mulai" name="waktu_mulai"
                               value="{{ old('waktu_mulai', $kegiatan->waktu_mulai) }}"
                               class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                    <div>
                        <label for="waktu_selesai" class="block text-sm font-medium text-slate-700 mb-1.5">Waktu Selesai <span class="text-red-500">*</span></label>
                        <input type="time" id="waktu_selesai" name="waktu_selesai"
                               value="{{ old('waktu_selesai', $kegiatan->waktu_selesai) }}"
                               class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                </div>

                <div class="max-w-xs">
                    <label for="max_peserta" class="block text-sm font-medium text-slate-700 mb-1.5">Maks. Peserta <span class="text-xs text-slate-400 font-normal">(opsional)</span></label>
                    <input type="number" id="max_peserta" name="max_peserta"
                           value="{{ old('max_peserta', $kegiatan->max_peserta) }}"
                           min="1" placeholder="Kosongkan = tidak terbatas"
                           class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                </div>

                <div class="max-w-xs">
                    <label for="assigned_to" class="block text-sm font-medium text-slate-700 mb-1.5">Penanggung Jawab <span class="text-xs text-slate-400 font-normal">(opsional)</span></label>
                    <select id="assigned_to" name="assigned_to"
                            class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                        <option value="">Pilih penanggung jawab</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('assigned_to', $kegiatan->assigned_to) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->role_label }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Section 2: Lokasi --}}
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
            <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center">2</span>
                Lokasi & Radius Absensi
            </h3>

            <div class="space-y-4">
                <div>
                    <label for="lokasi_nama" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lokasi <span class="text-red-500">*</span></label>
                    <input type="text" id="lokasi_nama" name="lokasi_nama"
                           value="{{ old('lokasi_nama', $kegiatan->lokasi_nama) }}"
                           class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                </div>

                <div>
                    <p class="text-xs text-slate-500 mb-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">info</span>
                        Klik pada peta untuk memindahkan titik lokasi.
                    </p>
                    <div id="map" class="border border-slate-200"></div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="lokasi_lat" class="block text-xs font-medium text-slate-600 mb-1.5">Latitude</label>
                        <input type="number" id="lokasi_lat" name="lokasi_lat"
                               value="{{ old('lokasi_lat', $kegiatan->lokasi_lat) }}"
                               step="any"
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                    <div>
                        <label for="lokasi_lng" class="block text-xs font-medium text-slate-600 mb-1.5">Longitude</label>
                        <input type="number" id="lokasi_lng" name="lokasi_lng"
                               value="{{ old('lokasi_lng', $kegiatan->lokasi_lng) }}"
                               step="any"
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-slate-700">Radius Absensi</label>
                        <span class="text-sm font-semibold text-primary" id="radius-label">{{ old('radius_meter', $kegiatan->radius_meter) }} meter</span>
                    </div>
                    <input type="range" id="radius_slider" name="radius_meter"
                           min="50" max="500" step="10"
                           value="{{ old('radius_meter', $kegiatan->radius_meter) }}"
                           class="w-full">
                    <div class="flex justify-between text-xs text-slate-400 mt-1">
                        <span>50m</span><span>250m</span><span>500m</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 3: Status --}}
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
            <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center">3</span>
                Status Kegiatan
            </h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach([
                    ['draft', 'Draft', 'edit_note'],
                    ['aktif', 'Aktif', 'event_available'],
                    ['selesai', 'Selesai', 'event_busy'],
                    ['dibatalkan', 'Dibatalkan', 'cancel'],
                ] as [$val, $label, $icon])
                <label class="relative cursor-pointer">
                    <input type="radio" name="status" value="{{ $val }}" class="sr-only peer"
                           {{ old('status', $kegiatan->status) === $val ? 'checked' : '' }}>
                    <div class="flex flex-col items-center gap-1.5 px-3 py-3 rounded-lg border-2 border-slate-200 peer-checked:border-primary peer-checked:bg-primary-light transition-all text-center">
                        <span class="material-symbols-outlined text-slate-400 text-[20px]">{{ $icon }}</span>
                        <span class="text-xs font-medium text-slate-600">{{ $label }}</span>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        {{-- QR Regenerate --}}
        <div class="bg-amber-50 border border-amber-200 rounded-lg px-5 py-4">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="regenerate_qr" value="1"
                       class="mt-0.5 w-4 h-4 rounded border-amber-300 text-amber-600 focus:ring-amber-500/20">
                <div>
                    <p class="text-sm font-medium text-amber-800">Regenerasi QR Code</p>
                    <p class="text-xs text-amber-600 mt-0.5">Centang jika ingin membuat QR code baru. QR lama akan kedaluwarsa.</p>
                </div>
            </label>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pb-4">
            <a href="{{ route('kegiatan.show', $kegiatan) }}"
               class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-dark transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[16px]">save</span>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lat = parseFloat(document.getElementById('lokasi_lat').value) || -6.2088;
    const lng = parseFloat(document.getElementById('lokasi_lng').value) || 106.8456;
    const r   = parseInt(document.getElementById('radius_slider').value) || 100;

    const map = L.map('map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap', maxZoom: 19 }).addTo(map);

    const icon = L.divIcon({
        className: '',
        html: `<div style="width:32px;height:32px;background:#3525cd;border:3px solid white;border-radius:50%;box-shadow:0 2px 8px rgba(53,37,205,0.4);"></div>`,
        iconSize: [32, 32], iconAnchor: [16, 16],
    });

    let marker = L.marker([lat, lng], { icon, draggable: true }).addTo(map);
    let circle = L.circle([lat, lng], { radius: r, color: '#3525cd', fillColor: '#3525cd', fillOpacity: 0.12, weight: 1.5, dashArray: '6,4' }).addTo(map);

    function updatePos(la, ln) {
        document.getElementById('lokasi_lat').value = la.toFixed(7);
        document.getElementById('lokasi_lng').value = ln.toFixed(7);
        marker.setLatLng([la, ln]);
        circle.setLatLng([la, ln]);
    }

    map.on('click', e => updatePos(e.latlng.lat, e.latlng.lng));
    marker.on('dragend', e => { const p = e.target.getLatLng(); updatePos(p.lat, p.lng); });

    document.getElementById('radius_slider').addEventListener('input', function () {
        document.getElementById('radius-label').textContent = this.value + ' meter';
        circle.setRadius(parseInt(this.value));
    });
});
</script>
@endpush

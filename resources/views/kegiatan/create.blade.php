@extends('layouts.app')

@section('title', 'Buat Kegiatan')
@section('breadcrumb', 'Kegiatan / Buat')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
    #map { height: 320px; border-radius: 0.5rem; z-index: 1; }
    .leaflet-container { font-family: 'Inter', sans-serif; }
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

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('kegiatan.index') }}"
           class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-md transition-colors">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-900">Buat Kegiatan Baru</h2>
            <p class="text-sm text-slate-500">Isi detail kegiatan dan atur lokasi absensi.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('kegiatan.store') }}" class="space-y-5">
        @csrf

        {{-- Section 1: Informasi Dasar --}}
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
            <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center">1</span>
                Informasi Dasar
            </h3>

            <div class="space-y-4">
                {{-- Judul --}}
                <div>
                    <label for="judul" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Judul Kegiatan <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="judul"
                           name="judul"
                           value="{{ old('judul') }}"
                           placeholder="Contoh: Rapat Koordinasi Bulanan"
                           class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900
                                  focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary
                                  @error('judul') border-red-300 bg-red-50 @enderror">
                    @error('judul')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                    <textarea id="deskripsi"
                              name="deskripsi"
                              rows="3"
                              placeholder="Deskripsi singkat tentang kegiatan ini..."
                              class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 resize-none
                                     focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">{{ old('deskripsi') }}</textarea>
                </div>

                {{-- Tanggal --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Tanggal Mulai <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               id="tanggal_mulai"
                               name="tanggal_mulai"
                               value="{{ old('tanggal_mulai') }}"
                               class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm
                                      focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary
                                      @error('tanggal_mulai') border-red-300 @enderror">
                        @error('tanggal_mulai')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="tanggal_selesai" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Tanggal Selesai <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               id="tanggal_selesai"
                               name="tanggal_selesai"
                               value="{{ old('tanggal_selesai') }}"
                               class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm
                                      focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary
                                      @error('tanggal_selesai') border-red-300 @enderror">
                        @error('tanggal_selesai')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Waktu --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="waktu_mulai" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Waktu Mulai <span class="text-red-500">*</span>
                        </label>
                        <input type="time"
                               id="waktu_mulai"
                               name="waktu_mulai"
                               value="{{ old('waktu_mulai') }}"
                               class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm
                                      focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                    <div>
                        <label for="waktu_selesai" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Waktu Selesai <span class="text-red-500">*</span>
                        </label>
                        <input type="time"
                               id="waktu_selesai"
                               name="waktu_selesai"
                               value="{{ old('waktu_selesai') }}"
                               class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm
                                      focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>
                </div>

                {{-- Max Peserta --}}
                <div class="max-w-xs">
                    <label for="max_peserta" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Maks. Peserta <span class="text-xs text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <input type="number"
                           id="max_peserta"
                           name="max_peserta"
                           value="{{ old('max_peserta') }}"
                           placeholder="Kosongkan = tidak terbatas"
                           min="1"
                           class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm
                                  focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                </div>

                {{-- Penanggung Jawab --}}
                <div class="max-w-xs">
                    <label for="assigned_to" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Penanggung Jawab <span class="text-xs text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <select id="assigned_to"
                            name="assigned_to"
                            class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm
                                   focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                        <option value="">Pilih penanggung jawab</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->role_label }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Section 2: Lokasi & Radius --}}
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
            <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center">2</span>
                Lokasi & Radius Absensi
            </h3>

            {{-- Nama lokasi --}}
            <div class="mb-4">
                <label for="lokasi_nama" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Nama Lokasi <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="lokasi_nama"
                       name="lokasi_nama"
                       value="{{ old('lokasi_nama') }}"
                       placeholder="Contoh: Aula Utama Sekolah"
                       class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm
                              focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary
                              @error('lokasi_nama') border-red-300 @enderror">
                @error('lokasi_nama')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Map --}}
            <div class="mb-4">
                <p class="text-xs text-slate-500 mb-2 flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">info</span>
                    Klik pada peta untuk menentukan titik lokasi absensi.
                </p>
                <div id="map" class="border border-slate-200"></div>
            </div>

            {{-- Koordinat --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="lokasi_lat" class="block text-xs font-medium text-slate-600 mb-1.5">Latitude</label>
                    <input type="number"
                           id="lokasi_lat"
                           name="lokasi_lat"
                           value="{{ old('lokasi_lat') }}"
                           step="any"
                           placeholder="-6.2088"
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm font-mono
                                  focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                </div>
                <div>
                    <label for="lokasi_lng" class="block text-xs font-medium text-slate-600 mb-1.5">Longitude</label>
                    <input type="number"
                           id="lokasi_lng"
                           name="lokasi_lng"
                           value="{{ old('lokasi_lng') }}"
                           step="any"
                           placeholder="106.8456"
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm font-mono
                                  focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                </div>
            </div>

            {{-- Radius slider --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="text-sm font-medium text-slate-700">Radius Absensi</label>
                    <span class="text-sm font-semibold text-primary" id="radius-label">
                        {{ old('radius_meter', 100) }} meter
                    </span>
                </div>
                <input type="range"
                       id="radius_slider"
                       name="radius_meter"
                       min="50"
                       max="500"
                       step="10"
                       value="{{ old('radius_meter', 100) }}"
                       class="w-full h-1.5 bg-slate-200 rounded-lg appearance-none cursor-pointer">
                <div class="flex justify-between text-xs text-slate-400 mt-1">
                    <span>50m</span>
                    <span>250m</span>
                    <span>500m</span>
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
                    ['draft', 'Draft', 'edit_note', 'slate'],
                    ['aktif', 'Aktif', 'event_available', 'green'],
                    ['selesai', 'Selesai', 'event_busy', 'blue'],
                    ['dibatalkan', 'Dibatalkan', 'cancel', 'red'],
                ] as [$val, $label, $icon, $color])
                <label class="relative cursor-pointer">
                    <input type="radio"
                           name="status"
                           value="{{ $val }}"
                           class="sr-only peer"
                           {{ old('status', 'draft') === $val ? 'checked' : '' }}>
                    <div class="flex flex-col items-center gap-1.5 px-3 py-3 rounded-lg border-2 border-slate-200
                                peer-checked:border-primary peer-checked:bg-primary-light transition-all text-center">
                        <span class="material-symbols-outlined text-slate-400 peer-checked:text-primary text-[20px]">{{ $icon }}</span>
                        <span class="text-xs font-medium text-slate-600">{{ $label }}</span>
                    </div>
                </label>
                @endforeach
            </div>
            @error('status')
            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pb-4">
            <a href="{{ route('kegiatan.index') }}"
               class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-dark transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[16px]">qr_code</span>
                Simpan & Generate QR
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Default: Jakarta
    const defaultLat = parseFloat(document.getElementById('lokasi_lat').value) || -6.2088;
    const defaultLng = parseFloat(document.getElementById('lokasi_lng').value) || 106.8456;
    const defaultRadius = parseInt(document.getElementById('radius_slider').value) || 100;

    const map = L.map('map').setView([defaultLat, defaultLng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(map);

    // Custom marker
    const markerIcon = L.divIcon({
        className: '',
        html: `<div style="width:32px;height:32px;background:#3525cd;border:3px solid white;border-radius:50%;box-shadow:0 2px 8px rgba(53,37,205,0.4);"></div>`,
        iconSize: [32, 32],
        iconAnchor: [16, 16],
    });

    let marker = L.marker([defaultLat, defaultLng], { icon: markerIcon, draggable: true }).addTo(map);
    let circle = L.circle([defaultLat, defaultLng], {
        radius: defaultRadius,
        color: '#3525cd',
        fillColor: '#3525cd',
        fillOpacity: 0.12,
        weight: 1.5,
        dashArray: '6,4',
    }).addTo(map);

    function updatePosition(lat, lng) {
        document.getElementById('lokasi_lat').value = lat.toFixed(7);
        document.getElementById('lokasi_lng').value = lng.toFixed(7);
        marker.setLatLng([lat, lng]);
        circle.setLatLng([lat, lng]);
    }

    // Klik peta
    map.on('click', e => updatePosition(e.latlng.lat, e.latlng.lng));

    // Drag marker
    marker.on('dragend', e => {
        const pos = e.target.getLatLng();
        updatePosition(pos.lat, pos.lng);
    });

    // Input manual koordinat
    ['lokasi_lat', 'lokasi_lng'].forEach(id => {
        document.getElementById(id).addEventListener('change', function () {
            const lat = parseFloat(document.getElementById('lokasi_lat').value);
            const lng = parseFloat(document.getElementById('lokasi_lng').value);
            if (!isNaN(lat) && !isNaN(lng)) {
                updatePosition(lat, lng);
                map.setView([lat, lng], 15);
            }
        });
    });

    // Radius slider
    const slider = document.getElementById('radius_slider');
    slider.addEventListener('input', function () {
        const r = parseInt(this.value);
        document.getElementById('radius-label').textContent = r + ' meter';
        circle.setRadius(r);
    });

    // Geolokasi user untuk default awal
    if (navigator.geolocation && !document.getElementById('lokasi_lat').value) {
        navigator.geolocation.getCurrentPosition(pos => {
            updatePosition(pos.coords.latitude, pos.coords.longitude);
            map.setView([pos.coords.latitude, pos.coords.longitude], 16);
        });
    }
});
</script>
@endpush

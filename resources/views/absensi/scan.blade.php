@extends('layouts.app')

@section('title', 'Scan Absensi')
@section('breadcrumb', 'Scan Absensi')

@push('styles')
<style>
    #reader {
        width: 100%;
        height: 100%;
        min-height: 320px;
        border-radius: 0.5rem;
        overflow: hidden;
    }
    #reader video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 0.5rem;
    }
    #reader img { display: none !important; }
    #reader__scan_region { position: relative; }
    #reader__dashboard { display: none; }
    .scanner-frame {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 10;
    }
    .corner {
        position: absolute;
        width: 24px;
        height: 24px;
        border-color: #fff;
        border-style: solid;
    }
    .corner-tl { top: 16px; left: 16px; border-width: 3px 0 0 3px; border-radius: 4px 0 0 0; }
    .corner-tr { top: 16px; right: 16px; border-width: 3px 3px 0 0; border-radius: 0 4px 0 0; }
    .corner-bl { bottom: 16px; left: 16px; border-width: 0 0 3px 3px; border-radius: 0 0 0 4px; }
    .corner-br { bottom: 16px; right: 16px; border-width: 0 3px 3px 0; border-radius: 0 0 4px 0; }
    @keyframes scan-line {
        0% { top: 10%; opacity: 1; }
        90% { top: 90%; opacity: 1; }
        100% { top: 90%; opacity: 0; }
    }
    .scan-line {
        position: absolute;
        left: 12px; right: 12px;
        height: 2px;
        background: linear-gradient(90deg, transparent, #a5b4fc, #4f46e5, #a5b4fc, transparent);
        border-radius: 99px;
        box-shadow: 0 0 12px #4f46e5;
        animation: scan-line 2.5s ease-in-out infinite;
    }
</style>
@endpush

@section('content')
<div class="max-w-md mx-auto">

    {{-- Header --}}
    <div class="mb-5">
        <h2 class="text-xl font-bold text-slate-900">Scan Absensi QR</h2>
        <p class="text-sm text-slate-500 mt-0.5">Arahkan kamera ke QR Code kegiatan untuk absensi.</p>
    </div>

    {{-- GPS Status Card --}}
    <div id="gps-card"
         class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 mb-4 flex items-center gap-3">
        <span class="material-symbols-outlined text-amber-500 text-[20px]">location_searching</span>
        <div>
            <p class="text-sm font-medium text-amber-800" id="gps-main">Mengambil lokasi GPS...</p>
            <p class="text-xs text-amber-600" id="gps-status">Harap izinkan akses lokasi</p>
        </div>
        <div class="ml-auto">
            <div class="w-4 h-4 border-2 border-amber-400 border-t-transparent rounded-full animate-spin"></div>
        </div>
    </div>

    {{-- Scanner Box --}}
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden mb-4">
        {{-- Scanner header --}}
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
            <p class="text-sm font-medium text-slate-700">Kamera QR Scanner</p>
            <div id="scanner-indicator" class="flex items-center gap-1.5">
                <div class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></div>
                <span class="text-xs text-slate-500">Memulai...</span>
            </div>
        </div>

        {{-- Scanner area --}}
        <div class="relative bg-slate-900 aspect-square">
            <div id="reader" class="w-full h-full"></div>
            <div class="scanner-frame">
                <div class="corner corner-tl"></div>
                <div class="corner corner-tr"></div>
                <div class="corner corner-bl"></div>
                <div class="corner corner-br"></div>
                <div class="scan-line" id="scan-anim"></div>
            </div>
        </div>

        {{-- Status text --}}
        <div class="px-4 py-3 text-center border-t border-slate-100">
            <p class="text-sm text-slate-500" id="scan-status">Menginisialisasi kamera...</p>
        </div>
    </div>

    {{-- Manual fallback --}}
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4 mb-4">
        <button type="button"
                onclick="toggleManual()"
                class="w-full flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors">
            <span class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">keyboard</span>
                Masukkan Token Manual
            </span>
            <span class="material-symbols-outlined text-[18px] transition-transform" id="manual-chevron">expand_more</span>
        </button>

        <div id="manual-form" class="hidden mt-4 space-y-3">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1.5">Token QR / Link Absensi</label>
                <input type="text"
                       id="manual-token"
                       placeholder="Masukkan token atau URL absensi dari panitia..."
                       autocomplete="off"
                       autocapitalize="off"
                       autocorrect="off"
                       spellcheck="false"
                       class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
            <button type="button"
                    onclick="submitManual()"
                    class="w-full py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-dark transition-colors">
                Proses Absensi
            </button>
        </div>
    </div>

    {{-- Info card --}}
    <div class="bg-slate-50 border border-slate-200 rounded-lg px-4 py-3">
        <p class="text-xs text-slate-500 font-medium mb-2">Catatan Penting:</p>
        <ul class="text-xs text-slate-400 space-y-1">
            <li class="flex items-start gap-1.5">
                <span class="material-symbols-outlined text-[12px] mt-0.5">check_small</span>
                Pastikan GPS/lokasi aktif di perangkat Anda
            </li>
            <li class="flex items-start gap-1.5">
                <span class="material-symbols-outlined text-[12px] mt-0.5">check_small</span>
                Absensi hanya berlaku dalam radius yang ditentukan
            </li>
            <li class="flex items-start gap-1.5">
                <span class="material-symbols-outlined text-[12px] mt-0.5">check_small</span>
                Setiap QR hanya bisa di-scan sekali per orang
            </li>
        </ul>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
let userLat      = null;
let userLng      = null;
let isProcessing = false;
let html5Qrcode  = null;
let cameraStarted = false;

// ── GPS ────────────────────────────────────────────────────────────
function initGPS() {
    if (!navigator.geolocation) {
        setGpsCard('error', 'GPS tidak didukung browser ini');
        return;
    }
    navigator.geolocation.watchPosition(
        pos => {
            userLat = pos.coords.latitude;
            userLng = pos.coords.longitude;
            const acc = Math.round(pos.coords.accuracy);
            setGpsCard('success',
                `Lokasi aktif — Akurasi ±${acc}m`,
                `${userLat.toFixed(5)}, ${userLng.toFixed(5)}`
            );
        },
        err => {
            setGpsCard('error', 'Gagal mendapatkan lokasi. Pastikan GPS aktif.');
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 5000 }
    );
}

function setGpsCard(type, msg, sub = '') {
    const card = document.getElementById('gps-card');
    const icon = card.querySelector('.material-symbols-outlined');
    const main = card.querySelector('#gps-main');
    const subEl = document.getElementById('gps-status');

    if (main) main.textContent = msg;
    if (subEl) subEl.textContent = sub;

    const spinner = card.querySelector('.animate-spin');
    if (spinner) spinner.remove();

    if (type === 'success') {
        card.className = 'rounded-lg px-4 py-3 mb-4 flex items-center gap-3 border bg-green-50 border-green-200';
        icon.textContent = 'my_location';
        icon.className = 'material-symbols-outlined text-green-600 text-[20px]';
    } else if (type === 'error') {
        card.className = 'rounded-lg px-4 py-3 mb-4 flex items-center gap-3 border bg-red-50 border-red-200';
        icon.textContent = 'location_off';
        icon.className = 'material-symbols-outlined text-red-500 text-[20px]';
    }
}

// ── QR Scanner (Html5Qrcode langsung, bukan Scanner wrapper) ──────
function initScanner() {
    // Gunakan Html5Qrcode (bukan Html5QrcodeScanner) agar
    // kita kontrol penuh tanpa UI bawaan library yang bisa konflik
    html5Qrcode = new Html5Qrcode('reader');

    Html5Qrcode.getCameras()
        .then(cameras => {
            if (!cameras || cameras.length === 0) {
                setScanStatus('Tidak ada kamera ditemukan', 'error');
                return;
            }

            // Pilih kamera belakang jika ada, fallback ke pertama
            const cam = cameras.find(c =>
                c.label.toLowerCase().includes('back') ||
                c.label.toLowerCase().includes('rear') ||
                c.label.toLowerCase().includes('belakang')
            ) || cameras[cameras.length - 1];

            startCamera(cam.id);
        })
        .catch(err => {
            console.error('getCameras error:', err);
            // Fallback: coba tanpa device id (biarkan browser pilih)
            startCamera(null);
        });
}

function startCamera(deviceId) {
    if (cameraStarted) return;

    const config = {
        fps: 30,
        qrbox: {
            width: Math.min(320, window.innerWidth - 40),
            height: Math.min(320, window.innerWidth - 40),
        },
        aspectRatio: 1.0,
        disableFlip: false,
        experimentalFeatures: {
            useBarCodeDetectorIfSupported: true,
        },
    };

    const cameraConstraint = deviceId
        ? { deviceId: { exact: deviceId } }
        : { facingMode: 'environment' };  // kamera belakang

    html5Qrcode.start(
        cameraConstraint,
        config,
        onScanSuccess,
        onScanFailure
    )
    .then(() => {
        cameraStarted = true;
        setScanStatus('Siap — arahkan ke QR Code', 'ready');
    })
    .catch(err => {
        console.error('Start camera error:', err);
        // Jika kamera belakang gagal, coba kamera manapun
        if (deviceId) {
            startCamera(null);
        } else {
            // Last resort: facingMode: user (kamera depan)
            html5Qrcode.start(
                { facingMode: 'user' },
                config,
                onScanSuccess,
                onScanFailure
            )
            .then(() => {
                cameraStarted = true;
                setScanStatus('Siap (kamera depan) — arahkan ke QR Code', 'ready');
            })
            .catch(finalErr => {
                console.error('All camera attempts failed:', finalErr);
                setScanStatus('Kamera tidak dapat diakses. Periksa izin browser.', 'error');
            });
        }
    });
}

function setScanStatus(msg, type = 'ready') {
    document.getElementById('scan-status').textContent = msg;
    const ind = document.getElementById('scanner-indicator');
    if (type === 'ready') {
        ind.innerHTML = '<div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div><span class="text-xs text-green-600">Aktif</span>';
    } else if (type === 'error') {
        ind.innerHTML = '<div class="w-2 h-2 bg-red-500 rounded-full"></div><span class="text-xs text-red-500">Error</span>';
    } else {
        ind.innerHTML = '<div class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></div><span class="text-xs text-slate-500">Memulai...</span>';
    }
}

function extractToken(value) {
    const raw = value.trim();
    const uuidMatch = raw.match(/[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}/i);
    if (uuidMatch) {
        return uuidMatch[0];
    }

    try {
        const url = new URL(raw);
        const pathParts = url.pathname.split('/').filter(Boolean);
        const scanIdx = pathParts.findIndex(p => p === 'scan');
        if (scanIdx !== -1 && pathParts[scanIdx + 1]) {
            return pathParts[scanIdx + 1];
        }
        const qToken = url.searchParams.get('token');
        if (qToken) {
            return qToken.trim();
        }
    } catch (e) {
        // Input bukan URL yang valid
    }

    return raw;
}

function onScanSuccess(decodedText) {
    if (isProcessing) return;

    // Hentikan scanner sementara saat processing
    if (html5Qrcode && cameraStarted) {
        html5Qrcode.pause();
    }

    const token = extractToken(decodedText);
    prosesAbsensi(token);
}

function onScanFailure(error) {
    // Silence — ini terjadi terus setiap frame yang tidak ada QR-nya
}

// ── Proses Absensi ─────────────────────────────────────────────────
async function prosesAbsensi(token) {
    if (isProcessing) return;
    isProcessing = true;

    setScanStatus('QR terdeteksi — memproses...');

    if (!userLat || !userLng) {
        await Swal.fire({
            icon: 'warning',
            title: 'GPS Belum Aktif',
            text: 'Lokasi GPS Anda belum terdeteksi. Pastikan GPS aktif dan izin lokasi diberikan.',
            confirmButtonColor: '#3525cd',
        });
        resumeScanner();
        return;
    }

    Swal.fire({
        title: 'Memproses Absensi...',
        text: 'Sedang memvalidasi lokasi dan QR Code',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading(),
    });

    try {
        const res = await fetch('{{ route("absensi.proses") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ token, lat: userLat, lng: userLng }),
        });

        const data = await res.json();

        if (data.success) {
            await Swal.fire({
                icon: 'success',
                title: 'Absensi Berhasil!',
                html: `
                    <div class="text-left space-y-1.5 text-sm">
                        <p><span class="text-slate-500">Nama:</span> <strong>${data.data.nama}</strong></p>
                        <p><span class="text-slate-500">Kegiatan:</span> <strong>${data.data.kegiatan}</strong></p>
                        <p><span class="text-slate-500">Waktu:</span> <strong>${data.data.waktu_absen}</strong></p>
                        <p><span class="text-slate-500">Status:</span>
                            <span class="font-semibold ${data.data.status === 'hadir' ? 'text-green-600' : 'text-amber-600'}">
                                ${data.data.status === 'hadir' ? '✓ Hadir' : '⏰ Terlambat'}
                            </span>
                        </p>
                        ${data.data.jarak_meter ? `<p><span class="text-slate-500">Jarak:</span> <strong>${data.data.jarak_meter}m</strong></p>` : ''}
                    </div>`,
                confirmButtonColor: '#16a34a',
                confirmButtonText: 'Selesai',
            });
        } else {
            const iconMap = { 'already_checked_in': 'info', 'out_of_range': 'error' };
            await Swal.fire({
                icon: iconMap[data.type] || 'warning',
                title: 'Absensi Gagal',
                text: data.message,
                confirmButtonColor: '#3525cd',
            });
        }
    } catch (err) {
        await Swal.fire({
            icon: 'error',
            title: 'Kesalahan Koneksi',
            text: 'Gagal terhubung ke server. Periksa koneksi internet Anda.',
            confirmButtonColor: '#3525cd',
        });
    } finally {
        resumeScanner();
    }
}

function resumeScanner() {
    isProcessing = false;
    setScanStatus('Siap — arahkan ke QR Code', 'ready');
    if (html5Qrcode && cameraStarted) {
        try { html5Qrcode.resume(); } catch(e) {}
    }
}

// ── Manual Token ───────────────────────────────────────────────────
function toggleManual() {
    const form = document.getElementById('manual-form');
    const chev = document.getElementById('manual-chevron');
    form.classList.toggle('hidden');
    chev.textContent = form.classList.contains('hidden') ? 'expand_more' : 'expand_less';
}

function submitManual() {
    const rawValue = document.getElementById('manual-token').value;
    const token = extractToken(rawValue);

    if (!token) {
        Toast.fire({ icon: 'warning', title: 'Token tidak boleh kosong' });
        return;
    }

    prosesAbsensi(token);
}

// ── Init ───────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    initGPS();
    initScanner();

    @if($token)
    setTimeout(() => prosesAbsensi('{{ $token }}'), 2000);
    @endif
});

// Cleanup saat user pindah halaman
window.addEventListener('beforeunload', () => {
    if (html5Qrcode && cameraStarted) {
        html5Qrcode.stop().catch(() => {});
    }
});
</script>
@endpush

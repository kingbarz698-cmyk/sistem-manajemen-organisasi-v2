<?php

namespace App\Http\Controllers;

use App\Http\Requests\AbsensiRequest;
use App\Models\Absensi;
use App\Models\Kegiatan;
use App\Models\PesertaKegiatan;
use App\Services\GeolocationService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function __construct(private GeolocationService $geo) {}

    /**
     * Tampilkan halaman scanner QR.
     */
    public function showScanner(Request $request)
    {
        // Bisa langsung load dengan token dari URL (deep link dari QR)
        $token = $request->get('token');
        $kegiatan = null;

        if ($token) {
            $kegiatan = Kegiatan::where('qr_token', $token)->first();
        }

        return view('absensi.scan', compact('kegiatan', 'token'));
    }

    /**
     * Proses scan QR — endpoint AJAX/POST.
     */
    public function prosesScan(AbsensiRequest $request)
    {
        $user = auth()->user();
        $data = $request->validated();

        // 1. Cari kegiatan berdasarkan token
        $kegiatan = Kegiatan::where('qr_token', $data['token'])->first();

        if (! $kegiatan) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid atau kegiatan tidak ditemukan.',
            ], 404);
        }

        // 2. Validasi status kegiatan harus aktif
        if ($kegiatan->status !== 'aktif') {
            return response()->json([
                'success' => false,
                'message' => 'Kegiatan ini tidak sedang aktif. Status: ' . $kegiatan->status_label,
            ], 422);
        }

        // 3. Validasi waktu kegiatan
        $now    = Carbon::now();
        $mulai  = Carbon::parse($kegiatan->tanggal_mulai->format('Y-m-d') . ' ' . $kegiatan->waktu_mulai);
        $selesai = Carbon::parse($kegiatan->tanggal_selesai->format('Y-m-d') . ' ' . $kegiatan->waktu_selesai);

        // Toleransi 30 menit sebelum mulai
        if ($now->lt($mulai->copy()->subMinutes(30))) {
            return response()->json([
                'success' => false,
                'message' => 'Kegiatan belum dimulai. Absensi dibuka mulai ' . $mulai->copy()->subMinutes(30)->format('d M Y H:i'),
            ], 422);
        }

        if ($now->gt($selesai)) {
            return response()->json([
                'success' => false,
                'message' => 'Waktu absensi telah berakhir. Kegiatan selesai pada ' . $selesai->format('d M Y H:i'),
            ], 422);
        }

        // 4. Cek apakah sudah absen
        $sudahAbsen = Absensi::where('kegiatan_id', $kegiatan->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($sudahAbsen) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi untuk kegiatan ini.',
                'type'    => 'already_checked_in',
            ], 422);
        }

        // 5. Validasi GPS — hanya jika kegiatan punya koordinat
        $jarakMeter = null;
        if ($kegiatan->lokasi_lat && $kegiatan->lokasi_lng) {
            $jarakMeter = $this->geo->hitungJarak(
                $data['lat'],
                $data['lng'],
                $kegiatan->lokasi_lat,
                $kegiatan->lokasi_lng
            );

            if ($jarakMeter > $kegiatan->radius_meter) {
                return response()->json([
                    'success'       => false,
                    'message'       => sprintf(
                        'Anda berada di luar area kegiatan. Jarak Anda: %s (batas: %d m)',
                        $this->geo->formatJarak($jarakMeter),
                        $kegiatan->radius_meter
                    ),
                    'type'          => 'out_of_range',
                    'jarak_meter'   => round($jarakMeter),
                    'radius_meter'  => $kegiatan->radius_meter,
                ], 422);
            }
        }

        // 6. Tentukan status: hadir atau terlambat
        $statusAbsen = $now->gt($mulai) ? 'terlambat' : 'hadir';
        if ($now->lte($mulai->copy()->addMinutes(15))) {
            $statusAbsen = 'hadir'; // Toleransi 15 menit = masih hadir
        }

        // 7. Simpan absensi
        $absensi = Absensi::create([
            'kegiatan_id' => $kegiatan->id,
            'user_id'     => $user->id,
            'waktu_absen' => $now,
            'lat_absen'   => $data['lat'],
            'lng_absen'   => $data['lng'],
            'jarak_meter' => $jarakMeter ? round($jarakMeter) : null,
            'metode'      => 'qr',
            'status'      => $statusAbsen,
        ]);

        // Update peserta_kegiatan jika ada
        PesertaKegiatan::updateOrCreate(
            ['kegiatan_id' => $kegiatan->id, 'user_id' => $user->id],
            ['status' => 'hadir']
        );

        return response()->json([
            'success'       => true,
            'message'       => 'Absensi berhasil! Status: ' . ucfirst($statusAbsen),
            'data'          => [
                'nama'          => $user->name,
                'kegiatan'      => $kegiatan->judul,
                'waktu_absen'   => $now->format('d M Y H:i:s'),
                'status'        => $statusAbsen,
                'jarak_meter'   => $jarakMeter ? round($jarakMeter) : null,
            ],
        ]);
    }

    /**
     * Riwayat absensi (semua user = admin/pengurus, diri sendiri = anggota).
     */
    public function riwayat(Request $request)
    {
        $user = auth()->user();

        $query = Absensi::with(['user', 'kegiatan'])->latest('waktu_absen');

        if ($user->isAnggota()) {
            $query->where('user_id', $user->id);
        }

        // Filter
        if ($kegiatanId = $request->get('kegiatan_id')) {
            $query->where('kegiatan_id', $kegiatanId);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $absensi  = $query->paginate(15)->withQueryString();
        $kegiatan = Kegiatan::orderBy('judul')->get(['id', 'judul']);

        return view('absensi.riwayat', compact('absensi', 'kegiatan'));
    }
}

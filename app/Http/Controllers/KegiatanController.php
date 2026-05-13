<?php

namespace App\Http\Controllers;

use App\Http\Requests\KegiatanRequest;
use App\Models\Kegiatan;
use App\Models\Notification;
use App\Models\User;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KegiatanController extends Controller
{
    public function __construct(private QrCodeService $qrCodeService) {}

    public function index(Request $request)
    {
        $query = Kegiatan::with('creator')->withCount('absensi', 'peserta');

        // Filter berdasarkan role
        if (auth()->user()->isPengurus()) {
            $query->where('created_by', auth()->id());
        }

        // Search
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi_nama', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        // Filter tanggal
        if ($tanggal = $request->get('tanggal')) {
            $query->whereDate('tanggal_mulai', $tanggal);
        }

        $kegiatan = $query->latest()->paginate(10)->withQueryString();

        // Pastikan QR Code tersedia untuk setiap item di halaman ini
        $kegiatan->getCollection()->each(function ($item) {
            $this->ensureQrExists($item);
        });

        return view('kegiatan.index', compact('kegiatan'));
    }

    public function create()
    {
        $users = User::where('status', 'active')->orderBy('name')->get();
        return view('kegiatan.create', compact('users'));
    }

    public function store(KegiatanRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        $data['qr_token']   = Str::uuid()->toString();

        // Normalisasi format waktu → pastikan HH:MM saja
        $data['waktu_mulai']   = substr($data['waktu_mulai'], 0, 5);
        $data['waktu_selesai'] = substr($data['waktu_selesai'], 0, 5);

        $kegiatan = Kegiatan::create($data);

        // Generate QR code
        try {
            $path = $this->qrCodeService->generate($kegiatan);
            $kegiatan->update(['qr_image_path' => $path]);
        } catch (\Exception $e) {
            // QR generation gagal tidak harus block create kegiatan
            logger()->error('QR generation failed: ' . $e->getMessage());
        }

        // Send notification to all anggota
        $this->sendKegiatanNotification($kegiatan);

        return redirect()->route('kegiatan.show', $kegiatan)
            ->with('success', "Kegiatan \"{$kegiatan->judul}\" berhasil dibuat dan QR code telah di-generate.");
    }

    private function sendKegiatanNotification(Kegiatan $kegiatan)
    {
        $anggota = User::where('role', 'anggota')->where('status', 'active')->get();
        foreach ($anggota as $user) {
            Notification::create([
                'user_id'      => $user->id,
                'type'         => 'kegiatan_baru',
                'title'        => 'Kegiatan Baru',
                'message'      => "Kegiatan baru telah dibuat: {$kegiatan->judul}",
                'related_type' => 'kegiatan',
                'related_id'   => $kegiatan->id,
            ]);
        }
    }

    public function show(Kegiatan $kegiatan)
    {
        $this->ensureQrExists($kegiatan);

        $kegiatan->load(['creator', 'peserta.user', 'absensi.user', 'tugas.assignedTo']);

        $statistik = [
            'total_peserta'  => $kegiatan->peserta->count(),
            'total_absensi'  => $kegiatan->absensi->count(),
            'hadir'          => $kegiatan->absensi->where('status', 'hadir')->count(),
            'terlambat'      => $kegiatan->absensi->where('status', 'terlambat')->count(),
            'tidak_hadir'    => $kegiatan->absensi->where('status', 'tidak_hadir')->count(),
            'tingkat_hadir'  => $kegiatan->tingkat_kehadiran,
        ];

        $assignableUsers = $kegiatan->peserta->map->user->filter()->values();
        if ($assignableUsers->isEmpty()) {
            $assignableUsers = User::where('status', 'active')->orderBy('name')->get();
        }

        return view('kegiatan.show', compact('kegiatan', 'statistik', 'assignableUsers'));
    }

    public function edit(Kegiatan $kegiatan)
    {
        // CheckKegiatanOwner middleware akan handle ini
        $this->ensureQrExists($kegiatan);

        $users = User::where('status', 'active')->orderBy('name')->get();
        return view('kegiatan.edit', compact('kegiatan', 'users'));
    }

    public function update(KegiatanRequest $request, Kegiatan $kegiatan)
    {
        $data = $request->validated();

        // Normalisasi format waktu
        $data['waktu_mulai']   = substr($data['waktu_mulai'], 0, 5);
        $data['waktu_selesai'] = substr($data['waktu_selesai'], 0, 5);

        $kegiatan->update($data);

        // Regenerate QR jika diminta
        if ($request->boolean('regenerate_qr')) {
            // Hapus file lama jika ada
            $this->qrCodeService->delete($kegiatan);
            
            // Perbarui token untuk keamanan
            $kegiatan->qr_token = Str::uuid()->toString();
            
            try {
                $path = $this->qrCodeService->generate($kegiatan);
                $kegiatan->update(['qr_image_path' => $path]);
            } catch (\Exception $e) {
                logger()->error('QR regeneration failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('kegiatan.show', $kegiatan)
            ->with('success', "Kegiatan \"{$kegiatan->judul}\" berhasil diperbarui.");
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $judul = $kegiatan->judul;

        // Hapus QR code dari storage
        $this->qrCodeService->delete($kegiatan);

        $kegiatan->delete();

        return redirect()->route('kegiatan.index')
            ->with('success', "Kegiatan \"{$judul}\" berhasil dihapus.");
    }

    /**
     * Memastikan file QR Code tersedia di storage. 
     * Jika record ada tapi file fisik hilang, generate ulang secara otomatis.
     */
    private function ensureQrExists(Kegiatan $kegiatan): void
    {
        $path = $kegiatan->qr_image_path;
        $exists = $path && \Illuminate\Support\Facades\Storage::disk('public')->exists($path);

        if (!$exists) {
            try {
                $newPath = $this->qrCodeService->generate($kegiatan);
                $kegiatan->update(['qr_image_path' => $newPath]);
            } catch (\Exception $e) {
                logger()->error("Gagal generate QR otomatis untuk kegiatan ID {$kegiatan->id}: " . $e->getMessage());
            }
        }
    }
}

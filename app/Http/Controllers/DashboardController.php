<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kegiatan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = auth()->user();

        return match ($user->role) {
            'admin'    => $this->adminDashboard(),
            'pengurus' => $this->pengurusDashboard($user),
            'anggota'  => $this->anggotaDashboard($user),
            default    => abort(403),
        };
    }

    private function adminDashboard()
    {
        // KPI Stats
        $stats = [
            'total_kegiatan'    => Kegiatan::bulanIni()->count(),
            'total_anggota'     => User::where('role', 'anggota')->where('status', 'active')->count(),
            'kegiatan_hari_ini' => Kegiatan::hariIni()->where('status', 'aktif')->count(),
            'tingkat_kehadiran' => $this->hitungTingkatKehadiran(),
        ];

        // Chart data: kehadiran 7 hari terakhir
        $chartKehadiran = $this->getChartKehadiran7Hari();

        // Chart data: distribusi status kegiatan
        $chartStatusKegiatan = [
            'aktif'      => Kegiatan::where('status', 'aktif')->count(),
            'draft'      => Kegiatan::where('status', 'draft')->count(),
            'selesai'    => Kegiatan::where('status', 'selesai')->count(),
            'dibatalkan' => Kegiatan::where('status', 'dibatalkan')->count(),
        ];

        // Tabel: 5 kegiatan terbaru
        $kegiatanTerbaru = Kegiatan::with('creator')
            ->withCount('absensi')
            ->latest()
            ->limit(5)
            ->get();

        // List: 5 absensi terbaru
        $absensiTerbaru = Absensi::with(['user', 'kegiatan'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.admin', compact(
            'stats',
            'chartKehadiran',
            'chartStatusKegiatan',
            'kegiatanTerbaru',
            'absensiTerbaru'
        ));
    }

    private function pengurusDashboard($user)
    {
        $kegiatanSaya = Kegiatan::where('created_by', $user->id)
            ->withCount('absensi', 'peserta')
            ->latest()
            ->get();

        $stats = [
            'total_kegiatan' => $kegiatanSaya->count(),
            'kegiatan_aktif' => $kegiatanSaya->where('status', 'aktif')->count(),
            'total_absensi'  => $kegiatanSaya->sum('absensi_count'),
            'pending_tugas'  => \App\Models\Tugas::where(function ($query) use ($user, $kegiatanSaya) {
                    $query->where('created_by', $user->id)
                          ->orWhereIn('kegiatan_id', $kegiatanSaya->pluck('id'));
                })
                ->where('status', 'pending')
                ->count(),
        ];

        $absensiPerKegiatan = $kegiatanSaya->map(fn ($k) => [
            'judul'           => $k->judul,
            'total_absensi'   => $k->absensi_count,
            'tingkat_hadir'   => $k->tingkat_kehadiran,
        ])->take(5);

        return view('dashboard.pengurus', compact('stats', 'kegiatanSaya', 'absensiPerKegiatan'));
    }

    private function anggotaDashboard($user)
    {
        $kegiatanDiikuti = \App\Models\PesertaKegiatan::where('user_id', $user->id)
            ->with('kegiatan')
            ->latest()
            ->get();

        $kegiatanAktif = \App\Models\Kegiatan::where('status', 'aktif')
            ->latest()
            ->get();

        $riwayatAbsensi = Absensi::where('user_id', $user->id)
            ->with('kegiatan')
            ->latest()
            ->limit(5)
            ->get();

        $tugasSaya = \App\Models\Tugas::where('assigned_to', $user->id)
            ->with('kegiatan')
            ->where('status', '!=', 'done')
            ->latest()
            ->get();

        // Tugas aktif (pending dan in_progress)
        $tugasAktif = \App\Models\Tugas::where('assigned_to', $user->id)
            ->whereIn('status', ['pending', 'in_progress'])
            ->latest()
            ->get();

        $stats = [
            'kegiatan_diikuti' => $kegiatanDiikuti->count(),
            'kegiatan_aktif'   => $kegiatanAktif->count(),
            'total_hadir'      => Absensi::where('user_id', $user->id)->where('status', '!=', 'tidak_hadir')->count(),
            'total_absensi'    => Absensi::where('user_id', $user->id)->count(),
            'pending_tugas'    => $tugasAktif->count(),
        ];

        $persentaseHadir = $stats['total_absensi'] > 0
            ? round(($stats['total_hadir'] / $stats['total_absensi']) * 100, 1)
            : 0;

        return view('dashboard.anggota', compact('stats', 'kegiatanDiikuti', 'kegiatanAktif', 'riwayatAbsensi', 'tugasSaya', 'tugasAktif', 'persentaseHadir'));
    }

    private function hitungTingkatKehadiran(): float
    {
        $total = Absensi::bulanIni()->count();
        if ($total === 0) return 0;

        $hadir = Absensi::bulanIni()->where('status', '!=', 'tidak_hadir')->count();
        return round(($hadir / $total) * 100, 1);
    }

    private function getChartKehadiran7Hari(): array
    {
        $labels = [];
        $hadir = [];
        $tidakHadir = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $labels[] = $tanggal->format('d M');

            $hadirCount = Absensi::whereDate('waktu_absen', $tanggal)
                ->where('status', '!=', 'tidak_hadir')
                ->count();

            $tidakHadirCount = Absensi::whereDate('waktu_absen', $tanggal)
                ->where('status', 'tidak_hadir')
                ->count();

            $hadir[]      = $hadirCount;
            $tidakHadir[] = $tidakHadirCount;
        }

        return compact('labels', 'hadir', 'tidakHadir');
    }
}

// Helper scope untuk Absensi — tambahkan di Absensi model jika belum ada
// Ini hanya di sini untuk referensi; sudah ditempatkan di model

<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\User;
use App\Services\LaporanService;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function __construct(private LaporanService $laporanService) {}

    public function index(Request $request)
    {
        $filters = $request->only([
            'kegiatan_id',
            'user_id',
            'status',
            'tanggal_mulai',
            'tanggal_selesai',
        ]);

        $query   = $this->laporanService->getAbsensiData($filters);
        $summary = $this->laporanService->getSummary(clone $query);
        $absensi = $query->paginate(15)->withQueryString();

        // Untuk dropdown filter
        $user = auth()->user();
        if ($user->isAdmin()) {
            $kegiatan = Kegiatan::orderBy('judul')->get(['id', 'judul']);
            $anggota  = User::where('role', 'anggota')->orderBy('name')->get(['id', 'name']);
        } else {
            // Pengurus hanya lihat kegiatan miliknya
            $kegiatan = Kegiatan::where('created_by', $user->id)->orderBy('judul')->get(['id', 'judul']);
            $anggota  = User::where('role', 'anggota')->orderBy('name')->get(['id', 'name']);
        }

        return view('laporan.index', compact('absensi', 'summary', 'filters', 'kegiatan', 'anggota'));
    }

    public function export(Request $request)
    {
        $filters = $request->only([
            'kegiatan_id',
            'user_id',
            'status',
            'tanggal_mulai',
            'tanggal_selesai',
        ]);

        $query = $this->laporanService->getAbsensiData($filters);

        return $this->laporanService->exportCsv($query);
    }

    public function exportPdf(Request $request)
    {
        $filters = $request->only([
            'kegiatan_id',
            'user_id',
            'status',
            'tanggal_mulai',
            'tanggal_selesai',
        ]);

        $query = $this->laporanService->getAbsensiData($filters);

        return $this->laporanService->exportPdf($query);
    }
}

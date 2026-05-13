<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Kegiatan;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;
use TCPDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanAbsensiExport;

class LaporanService
{
    /**
     * Ambil data absensi berdasarkan filter.
     */
    public function getAbsensiData(array $filters): \Illuminate\Database\Eloquent\Builder
    {
        $query = Absensi::with(['user', 'kegiatan'])
            ->orderBy('waktu_absen', 'desc');

        if (! empty($filters['kegiatan_id'])) {
            $query->where('kegiatan_id', $filters['kegiatan_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (! empty($filters['tanggal_mulai'])) {
            $query->whereDate('waktu_absen', '>=', $filters['tanggal_mulai']);
        }

        if (! empty($filters['tanggal_selesai'])) {
            $query->whereDate('waktu_absen', '<=', $filters['tanggal_selesai']);
        }

        return $query;
    }

    /**
     * Hitung summary statistik absensi.
     */
    public function getSummary(\Illuminate\Database\Eloquent\Builder $query): array
    {
        $data = $query->get();

        $total      = $data->count();
        $hadir      = $data->where('status', 'hadir')->count();
        $terlambat  = $data->where('status', 'terlambat')->count();
        $tidakHadir = $data->where('status', 'tidak_hadir')->count();

        return [
            'total'        => $total,
            'hadir'        => $hadir,
            'terlambat'    => $terlambat,
            'tidak_hadir'  => $tidakHadir,
            'persentase'   => $total > 0
                ? round((($hadir + $terlambat) / $total) * 100, 1)
                : 0,
        ];
    }

    /**
     * Export data absensi ke Excel.
     */
    public function exportCsv(\Illuminate\Database\Eloquent\Builder $query): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return Excel::download(new LaporanAbsensiExport($query), 'laporan-absensi-' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Export data absensi ke PDF.
     */
    public function exportPdf(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Http\Response
    {
        $absensi = $query->get();

        // Buat PDF
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('SIMAS');
        $pdf->SetTitle('Laporan Absensi');
        $pdf->SetSubject('Laporan Absensi Kegiatan');

        // Set margins
        $pdf->SetMargins(15, 20, 15);
        $pdf->SetHeaderMargin(10);
        $pdf->SetFooterMargin(10);

        // Set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, 15);

        // Set font
        $pdf->SetFont('helvetica', '', 10);

        // Add a page
        $pdf->AddPage();

        // Title
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, 'Laporan Absensi Kegiatan', 0, 1, 'C');
        $pdf->Ln(5);

        // Summary
        $total = $absensi->count();
        $hadir = $absensi->where('status', 'hadir')->count();
        $terlambat = $absensi->where('status', 'terlambat')->count();
        $tidakHadir = $absensi->where('status', 'tidak_hadir')->count();
        $persentase = $total > 0 ? round((($hadir + $terlambat) / $total) * 100, 1) : 0;

        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(40, 6, 'Total Data:', 0, 0);
        $pdf->Cell(20, 6, $total, 0, 0);
        $pdf->Cell(40, 6, 'Hadir:', 0, 0);
        $pdf->Cell(20, 6, $hadir, 0, 0);
        $pdf->Cell(40, 6, 'Terlambat:', 0, 0);
        $pdf->Cell(20, 6, $terlambat, 0, 1);

        $pdf->Cell(40, 6, 'Tidak Hadir:', 0, 0);
        $pdf->Cell(20, 6, $tidakHadir, 0, 0);
        $pdf->Cell(40, 6, 'Tingkat Hadir:', 0, 0);
        $pdf->Cell(20, 6, $persentase . '%', 0, 1);
        $pdf->Ln(5);

        // Table header
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C', true);
        $pdf->Cell(45, 8, 'Nama Peserta', 1, 0, 'C', true);
        $pdf->Cell(60, 8, 'Kegiatan', 1, 0, 'C', true);
        $pdf->Cell(20, 8, 'Tanggal', 1, 0, 'C', true);
        $pdf->Cell(18, 8, 'Waktu', 1, 0, 'C', true);
        $pdf->Cell(22, 8, 'Status', 1, 0, 'C', true);
        $pdf->Cell(15, 8, 'Metode', 1, 1, 'C', true);

        // Table data
        $pdf->SetFont('helvetica', '', 8);
        $fill = false;
        foreach ($absensi as $index => $row) {
            // No
            $pdf->Cell(10, 6, $index + 1, 1, 0, 'C', $fill);

            // Nama Peserta
            $nama = $row->user->name ?? '-';
            $pdf->Cell(45, 6, $nama, 1, 0, 'L', $fill);

            // Kegiatan
            $kegiatan = $row->kegiatan->judul ?? '-';
            $pdf->Cell(60, 6, $kegiatan, 1, 0, 'L', $fill);

            // Tanggal
            $pdf->Cell(20, 6, $row->kegiatan->tanggal_mulai?->format('d/m/Y') ?? '-', 1, 0, 'C', $fill);

            // Waktu
            $pdf->Cell(18, 6, $row->waktu_absen?->format('H:i') ?? '-', 1, 0, 'C', $fill);

            // Status
            $pdf->Cell(22, 6, ucfirst(str_replace('_', ' ', $row->status)), 1, 0, 'C', $fill);

            // Metode
            $pdf->Cell(15, 6, strtoupper($row->metode), 1, 1, 'C', $fill);

            $fill = !$fill;
        }

        // Output PDF
        $filename = 'laporan-absensi-' . now()->format('Y-m-d') . '.pdf';
        return response($pdf->Output($filename, 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}

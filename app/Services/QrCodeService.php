<?php

namespace App\Services;

use App\Models\Kegiatan;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    /**
     * Generate QR code untuk kegiatan dan simpan ke storage.
     * Returns path relatif dari storage/public/.
     */
    public function generate(Kegiatan $kegiatan): string
    {
        if (empty($kegiatan->qr_token)) {
            $kegiatan->qr_token = \Illuminate\Support\Str::uuid()->toString();
            $kegiatan->save();
        }

        $url = route('absensi.scan', ['token' => $kegiatan->qr_token]);

        // Generate SVG QR (tidak butuh GD extension)
        $qrSvg = QrCode::format('svg')
            ->size(300)
            ->margin(1)
            ->errorCorrection('H')
            ->generate($url);

        $filename = 'qrcodes/qr_' . $kegiatan->id . '_' . $kegiatan->qr_token . '.svg';

        Storage::disk('public')->put($filename, $qrSvg);

        return $filename;
    }

    /**
     * Hapus QR code lama dari storage.
     */
    public function delete(Kegiatan $kegiatan): void
    {
        if ($kegiatan->qr_image_path) {
            Storage::disk('public')->delete($kegiatan->qr_image_path);
        }
    }

    /**
     * Regenerate QR (hapus lama, buat baru dengan token baru).
     */
    public function regenerate(Kegiatan $kegiatan): string
    {
        $this->delete($kegiatan);
        return $this->generate($kegiatan);
    }
}

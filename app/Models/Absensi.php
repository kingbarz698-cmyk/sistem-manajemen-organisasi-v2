<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'kegiatan_id',
        'user_id',
        'waktu_absen',
        'lat_absen',
        'lng_absen',
        'jarak_meter',
        'metode',
        'status',
        'foto_selfie',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_absen' => 'datetime',
            'lat_absen'   => 'float',
            'lng_absen'   => 'float',
            'jarak_meter' => 'integer',
        ];
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeBulanIni($query)
    {
        return $query->whereMonth('waktu_absen', now()->month)
                     ->whereYear('waktu_absen', now()->year);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'hadir'       => 'Hadir',
            'terlambat'   => 'Terlambat',
            'tidak_hadir' => 'Tidak Hadir',
            default       => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'hadir'       => 'green',
            'terlambat'   => 'amber',
            'tidak_hadir' => 'red',
            default       => 'gray',
        };
    }
}

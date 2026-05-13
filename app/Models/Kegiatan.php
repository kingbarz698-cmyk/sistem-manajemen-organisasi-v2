<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi_nama',
        'lokasi_lat',
        'lokasi_lng',
        'radius_meter',
        'qr_token',
        'qr_image_path',
        'status',
        'created_by',
        'assigned_to',
        'max_peserta',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai'   => 'date',
            'tanggal_selesai' => 'date',
            'lokasi_lat'      => 'float',
            'lokasi_lng'      => 'float',
            'radius_meter'    => 'integer',
            'max_peserta'     => 'integer',
        ];
    }

    // ── Boot ───────────────────────────────────────────────────

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $kegiatan) {
            if (empty($kegiatan->qr_token)) {
                $kegiatan->qr_token = Str::uuid()->toString();
            }
        });
    }

    // ── Relationships ──────────────────────────────────────────

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function peserta(): HasMany
    {
        return $this->hasMany(PesertaKegiatan::class);
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class);
    }

    // ── Scopes ────────────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal_mulai', today());
    }

    public function scopeBulanIni($query)
    {
        return $query->whereMonth('tanggal_mulai', now()->month)
                     ->whereYear('tanggal_mulai', now()->year);
    }

    // ── Accessors ─────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft'       => 'Draft',
            'aktif'       => 'Aktif',
            'selesai'     => 'Selesai',
            'dibatalkan'  => 'Dibatalkan',
            default       => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft'      => 'gray',
            'aktif'      => 'green',
            'selesai'    => 'blue',
            'dibatalkan' => 'red',
            default      => 'gray',
        };
    }

    public function getQrImageUrlAttribute(): ?string
    {
        if ($this->qr_image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->qr_image_path)) {
            return asset('storage/' . $this->qr_image_path);
        }
        return null;
    }

    public function getSedangBerlangsungAttribute(): bool
    {
        $now = now();
        $mulai = Carbon::parse($this->tanggal_mulai->format('Y-m-d') . ' ' . $this->waktu_mulai);
        $selesai = Carbon::parse($this->tanggal_selesai->format('Y-m-d') . ' ' . $this->waktu_selesai);

        return $now->between($mulai, $selesai) && $this->status === 'aktif';
    }

    public function getTingkatKehadiranAttribute(): float
    {
        $total = $this->absensi()->count();
        if ($total === 0) return 0;

        $hadir = $this->absensi()->where('status', '!=', 'tidak_hadir')->count();
        return round(($hadir / $total) * 100, 1);
    }
}

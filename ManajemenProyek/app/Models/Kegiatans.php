<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatans extends Model
{
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_DONE = 'done';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'nama',
        'tanggal',
        'waktu',
        'tipe',
        'deskripsi',
        'status',
        'catatan_pelaksanaan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function fotos(): HasMany
    {
        return $this->hasMany(KegiatanFoto::class, 'kegiatan_id')->orderBy('urutan');
    }

    public function getTipeLabelAttribute(): string
    {
        return match ($this->tipe) {
            'sholat' => 'Sholat & Ibadah',
            'pengajian' => 'Pengajian & Kajian',
            'sosial' => 'Sosial & Kemasyarakatan',
            'khusus' => 'Kegiatan Khusus',
            default => $this->tipe,
        };
    }

    public function getTipeBadgeAttribute(): string
    {
        return match ($this->tipe) {
            'sholat' => 'badge-sholat',
            'pengajian' => 'badge-pengajian',
            'sosial' => 'badge-sosial',
            'khusus' => 'badge-khusus',
            default => '',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DONE => 'Terlaksana',
            self::STATUS_CANCELLED => 'Tidak Terlaksana',
            default => 'Terjadwal',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DONE => 'success',
            self::STATUS_CANCELLED => 'danger',
            default => 'warning',
        };
    }

    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DONE => 'OK',
            self::STATUS_CANCELLED => 'X',
            default => '...',
        };
    }

    public function getFormattedWaktuAttribute(): ?string
    {
        return $this->normalizeWaktu($this->waktu);
    }

    public function getFormWaktuAttribute(): string
    {
        return $this->normalizeWaktu($this->waktu) ?? '';
    }

    public function getIsDoneAttribute(): bool
    {
        return $this->status === self::STATUS_DONE;
    }

    public function getIsCancelledAttribute(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function getIsScheduledAttribute(): bool
    {
        return $this->status === self::STATUS_SCHEDULED;
    }

    private function normalizeWaktu(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        $normalized = str_replace('.', ':', $value);

        if (preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', $normalized, $matches) === 1) {
            return sprintf('%02d:%02d', (int) $matches[1], (int) $matches[2]);
        }

        if (preg_match('/^(\d{1,2})[:.](\d{2})\s*[- ].*$/', $value, $matches) === 1) {
            return sprintf('%02d:%02d', (int) $matches[1], (int) $matches[2]);
        }

        return null;
    }
}

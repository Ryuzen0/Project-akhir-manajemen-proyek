<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonasiSetting extends Model
{
    protected $table = 'donasi_settings';

    protected $fillable = [
        'program_nama',
        'program_deskripsi',
        'target_amount',
        'collected_amount',
        'donatur_count',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Persentase otomatis
    public function getPersenAttribute(): int
    {
        if ($this->target_amount <= 0) return 0;
        return min(100, (int) round(($this->collected_amount / $this->target_amount) * 100));
    }

    // Sisa dana
    public function getSisaAttribute(): int
    {
        return max(0, $this->target_amount - $this->collected_amount);
    }

    // Format Rupiah
    public function getTargetFormatAttribute(): string
    {
        return self::formatRupiah($this->target_amount);
    }

    public function getCollectedFormatAttribute(): string
    {
        return self::formatRupiah($this->collected_amount);
    }

    public function getSisaFormatAttribute(): string
    {
        return self::formatRupiah($this->sisa);
    }

    public static function formatRupiah(int $amount): string
    {
        if ($amount >= 1_000_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000_000, 1, ',', '.') . ' M';
        }
        if ($amount >= 1_000_000) {
            $jt = $amount / 1_000_000;
            return 'Rp ' . ($jt == floor($jt) ? number_format($jt, 0, ',', '.') : number_format($jt, 1, ',', '.')) . ' Jt';
        }
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    // Ambil setting aktif (selalu row pertama / aktif)
    public static function getActive(): self
    {
        return self::where('is_active', true)->first()
            ?? self::first()
            ?? self::create([
                'program_nama'     => 'Program Donasi Masjid',
                'target_amount'    => 100000000,
                'collected_amount' => 0,
                'donatur_count'    => 0,
            ]);
    }
}

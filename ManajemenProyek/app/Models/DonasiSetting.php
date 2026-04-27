<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DonasiSetting extends Model
{
    protected $table = 'donasi_settings';

    protected $fillable = [
        'slug',
        'program_nama',
        'program_deskripsi',
        'icon',
        'card_color',
        'accent_color',
        'target_amount',
        'collected_amount',
        'donatur_count',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'target_amount' => 'integer',
        'collected_amount' => 'integer',
        'donatur_count' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $program): void {
            $baseSlug = Str::slug($program->program_nama ?: 'program-donasi') ?: 'program-donasi';
            $slug = $baseSlug;
            $suffix = 2;

            while (
                static::query()
                    ->where('slug', $slug)
                    ->whereKeyNot($program->getKey())
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $suffix;
                $suffix++;
            }

            $program->slug = $slug;
            $program->icon = filled($program->icon) ? $program->icon : '💚';
            $program->card_color = $program->card_color ?: '#e8f5f0';
            $program->accent_color = $program->accent_color ?: '#1F7A63';
        });
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(DonasiTransaction::class, 'donasi_setting_id');
    }

    public static function getPrograms(): Collection
    {
        return static::query()->ordered()->get();
    }

    public function getPersenAttribute(): int
    {
        if ($this->target_amount <= 0) {
            return 0;
        }

        return min(100, (int) round(($this->collected_amount / $this->target_amount) * 100));
    }

    public function getSisaAttribute(): int
    {
        return max(0, $this->target_amount - $this->collected_amount);
    }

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

    public function getStatusLabelAttribute(): string
    {
        return $this->is_active ? 'Target aktif' : 'Sementara ditutup';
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

    public static function getActive(): self
    {
        return self::query()->ordered()->where('is_active', true)->first()
            ?? self::query()->ordered()->first()
            ?? self::create([
                'slug' => 'program-donasi',
                'program_nama'     => 'Program Donasi Masjid',
                'program_deskripsi' => 'Program utama untuk kebutuhan dan pengembangan masjid.',
                'icon' => '💚',
                'card_color' => '#e8f5f0',
                'accent_color' => '#1F7A63',
                'target_amount'    => 100000000,
                'collected_amount' => 0,
                'donatur_count'    => 0,
                'is_active' => true,
                'sort_order' => 1,
            ]);
    }

    public function toLivePayload(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->program_nama,
            'description' => $this->program_deskripsi,
            'icon' => $this->icon,
            'card_color' => $this->card_color,
            'accent_color' => $this->accent_color,
            'target_amount' => $this->target_amount,
            'collected_amount' => $this->collected_amount,
            'donatur_count' => $this->donatur_count,
            'persen' => $this->persen,
            'sisa' => $this->sisa,
            'target_format' => $this->target_format,
            'collected_format' => $this->collected_format,
            'sisa_format' => $this->sisa_format,
            'status_label' => $this->status_label,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
        ];
    }
}

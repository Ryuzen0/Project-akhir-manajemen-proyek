<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DonasiTransaction extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';

    protected $table = 'donasi_transactions';

    protected $fillable = [
        'donasi_setting_id',
        'transaction_code',
        'nama_donatur',
        'email',
        'whatsapp',
        'amount',
        'catatan',
        'bukti_transfer_path',
        'status',
        'verified_at',
        'verified_by',
        'rejected_at',
    ];

    protected $casts = [
        'amount' => 'integer',
        'verified_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $transaction): void {
            if (blank($transaction->transaction_code)) {
                $transaction->transaction_code = static::generateTransactionCode();
            }
        });
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(DonasiSetting::class, 'donasi_setting_id');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeRecent(Builder $query): Builder
    {
        return $query->latest()->latest('id');
    }

    public function getAmountFormatAttribute(): string
    {
        return DonasiSetting::formatRupiah($this->amount);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_VERIFIED => 'Terverifikasi',
            self::STATUS_REJECTED => 'Ditolak',
            default => 'Menunggu verifikasi',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_VERIFIED => 'success',
            self::STATUS_REJECTED => 'danger',
            default => 'warning',
        };
    }

    public function getProofUrlAttribute(): ?string
    {
        return $this->bukti_transfer_path ? Storage::url($this->bukti_transfer_path) : null;
    }

    public static function generateTransactionCode(): string
    {
        do {
            $code = 'DON-' . now()->format('ymd') . '-' . Str::upper(Str::random(6));
        } while (static::query()->where('transaction_code', $code)->exists());

        return $code;
    }
}

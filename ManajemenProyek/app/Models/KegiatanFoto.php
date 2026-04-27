<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class KegiatanFoto extends Model
{
    protected $table = 'kegiatan_fotos';

    protected $fillable = ['kegiatan_id', 'path', 'caption', 'urutan'];

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatans::class, 'kegiatan_id');
    }

    // URL lengkap foto
    public function getUrlAttribute(): string
    {
        return Storage::url($this->path);
    }

    // Hapus file fisik saat record dihapus
    protected static function booted(): void
    {
        static::deleting(function (self $foto) {
            if (Storage::disk('public')->exists($foto->path)) {
                Storage::disk('public')->delete($foto->path);
            }
        });
    }
}

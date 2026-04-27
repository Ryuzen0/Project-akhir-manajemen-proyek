<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected $fillable = [
        'announcement_is_active',
        'announcement_badge',
        'announcement_title',
        'announcement_text',
        'announcement_link_label',
        'announcement_link_url',
        'whatsapp_number',
        'contact_person_name',
        'contact_email',
        'qris_image_path',
        'qris_title',
        'qris_note',
        'faq_items',
        'routine_schedules',
    ];

    protected $casts = [
        'announcement_is_active' => 'boolean',
        'faq_items' => 'array',
        'routine_schedules' => 'array',
    ];

    public static function current(): self
    {
        if (!Schema::hasTable((new static())->getTable())) {
            return new static(static::defaultPayload());
        }

        return static::query()->first() ?? static::query()->create(static::defaultPayload());
    }

    public static function defaultPayload(): array
    {
        return [
            'announcement_is_active' => (bool) config('masjid.announcement.is_active', true),
            'announcement_badge' => (string) config('masjid.announcement.badge', 'Info Jamaah'),
            'announcement_title' => (string) config('masjid.announcement.title', ''),
            'announcement_text' => (string) config('masjid.announcement.text', ''),
            'announcement_link_label' => (string) config('masjid.announcement.link_label', ''),
            'announcement_link_url' => (string) config('masjid.announcement.link_url', ''),
            'whatsapp_number' => (string) config('masjid.whatsapp_number', ''),
            'contact_person_name' => (string) config('masjid.contact_person_name', ''),
            'contact_email' => (string) config('masjid.contact_email', ''),
            'qris_title' => (string) config('masjid.qris.title', 'Donasi cepat via QRIS'),
            'qris_note' => (string) config('masjid.qris.note', ''),
            'faq_items' => config('masjid.faq_items', []),
            'routine_schedules' => config('masjid.routine_schedules', []),
        ];
    }

    public function getFaqItemsResolvedAttribute(): array
    {
        return $this->normalizeFaqItems($this->faq_items ?: config('masjid.faq_items', []));
    }

    public function getRoutineSchedulesResolvedAttribute(): array
    {
        return $this->normalizeRoutineSchedules($this->routine_schedules ?: config('masjid.routine_schedules', []));
    }

    public function getQrisUrlAttribute(): ?string
    {
        return $this->qris_image_path ? Storage::url($this->qris_image_path) : null;
    }

    public function getWhatsappLinkAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp_number);

        if (!$digits) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return 'https://wa.me/' . $digits;
    }

    public function replaceQrisImage(string $path): void
    {
        if ($this->qris_image_path && Storage::disk('public')->exists($this->qris_image_path)) {
            Storage::disk('public')->delete($this->qris_image_path);
        }

        $this->qris_image_path = $path;
    }

    public function removeQrisImage(): void
    {
        if ($this->qris_image_path && Storage::disk('public')->exists($this->qris_image_path)) {
            Storage::disk('public')->delete($this->qris_image_path);
        }

        $this->qris_image_path = null;
    }

    private function normalizeFaqItems(array $items): array
    {
        return collect($items)
            ->map(function ($item) {
                return [
                    'question' => trim((string) ($item['question'] ?? '')),
                    'answer' => trim((string) ($item['answer'] ?? '')),
                ];
            })
            ->filter(fn(array $item) => filled($item['question']) && filled($item['answer']))
            ->values()
            ->all();
    }

    private function normalizeRoutineSchedules(array $items): array
    {
        return collect($items)
            ->map(function ($item) {
                $color = trim((string) ($item['color'] ?? '#1F7A63'));

                return [
                    'title' => trim((string) ($item['title'] ?? '')),
                    'schedule' => trim((string) ($item['schedule'] ?? '')),
                    'color' => preg_match('/^#[0-9A-Fa-f]{6}$/', $color) === 1 ? $color : '#1F7A63',
                    'description' => trim((string) ($item['description'] ?? '')),
                ];
            })
            ->filter(fn(array $item) => filled($item['title']) && filled($item['schedule']))
            ->values()
            ->all();
    }
}

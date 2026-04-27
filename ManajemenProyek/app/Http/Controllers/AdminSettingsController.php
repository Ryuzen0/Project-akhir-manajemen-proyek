<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class AdminSettingsController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::current();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'announcement_is_active' => 'nullable|boolean',
            'announcement_badge' => 'nullable|string|max:120',
            'announcement_title' => 'nullable|string|max:255',
            'announcement_text' => 'nullable|string|max:2000',
            'announcement_link_label' => 'nullable|string|max:120',
            'announcement_link_url' => 'nullable|string|max:255',
            'whatsapp_number' => 'nullable|string|max:30',
            'contact_person_name' => 'nullable|string|max:120',
            'contact_email' => 'nullable|email|max:160',
            'qris_title' => 'nullable|string|max:120',
            'qris_note' => 'nullable|string|max:2000',
            'qris_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'remove_qris_image' => 'nullable|boolean',
            'faq_raw' => 'nullable|string|max:12000',
            'routine_raw' => 'nullable|string|max:12000',
        ], [
            'qris_image.image' => 'File QRIS harus berupa gambar.',
            'qris_image.mimes' => 'Format gambar QRIS harus JPG, PNG, atau WebP.',
            'qris_image.max' => 'Ukuran gambar QRIS maksimal 3 MB.',
        ]);

        $settings = SiteSetting::current();

        $settings->fill([
            'announcement_is_active' => $request->boolean('announcement_is_active'),
            'announcement_badge' => $validated['announcement_badge'] ?? null,
            'announcement_title' => $validated['announcement_title'] ?? null,
            'announcement_text' => $validated['announcement_text'] ?? null,
            'announcement_link_label' => $validated['announcement_link_label'] ?? null,
            'announcement_link_url' => $validated['announcement_link_url'] ?? null,
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            'contact_person_name' => $validated['contact_person_name'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
            'qris_title' => $validated['qris_title'] ?? null,
            'qris_note' => $validated['qris_note'] ?? null,
            'faq_items' => $this->parseFaqRaw($validated['faq_raw'] ?? ''),
            'routine_schedules' => $this->parseRoutineRaw($validated['routine_raw'] ?? ''),
        ]);

        if ($request->boolean('remove_qris_image')) {
            $settings->removeQrisImage();
        }

        if ($request->hasFile('qris_image')) {
            $settings->replaceQrisImage($request->file('qris_image')->store('qris', 'public'));
        }

        $settings->save();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan website berhasil diperbarui.');
    }

    private function parseFaqRaw(string $raw): array
    {
        return collect(preg_split('/\r\n|\r|\n/', trim($raw)))
            ->map(function ($line) {
                [$question, $answer] = array_pad(explode('||', $line, 2), 2, '');

                return [
                    'question' => trim($question),
                    'answer' => trim($answer),
                ];
            })
            ->filter(fn(array $item) => filled($item['question']) && filled($item['answer']))
            ->values()
            ->all();
    }

    private function parseRoutineRaw(string $raw): array
    {
        return collect(preg_split('/\r\n|\r|\n/', trim($raw)))
            ->map(function ($line) {
                [$title, $schedule, $color, $description] = array_pad(explode('||', $line, 4), 4, '');
                $color = trim($color);

                return [
                    'title' => trim($title),
                    'schedule' => trim($schedule),
                    'color' => preg_match('/^#[0-9A-Fa-f]{6}$/', $color) === 1 ? $color : '#1F7A63',
                    'description' => trim($description),
                ];
            })
            ->filter(fn(array $item) => filled($item['title']) && filled($item['schedule']))
            ->values()
            ->all();
    }
}

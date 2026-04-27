<?php

namespace App\Http\Controllers;

use App\Models\DonasiSetting;
use App\Models\DonasiTransaction;
use App\Models\Kegiatans;
use App\Models\KegiatanFoto;
use App\Models\SiteSetting;

class WelcomeController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::current();

        $kegiatan = Kegiatans::query()
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->get()
            ->groupBy(fn($k) => $k->tanggal->format('Y-m-d'))
            ->map(fn($items) => $items->map(fn($k) => [
                'name' => $k->nama,
                'time' => $k->formatted_waktu ?? '',
                'type' => $k->tipe,
                'desc' => $k->deskripsi ?? '',
                'status' => $k->status_label,
            ])->values());

        $kegiatanTerdekat = Kegiatans::query()
            ->whereDate('tanggal', '>=', now())
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->take(3)
            ->get();

        $homeStats = [
            'upcoming_count' => Kegiatans::query()->whereDate('tanggal', '>=', today())->count(),
            'done_count' => Kegiatans::query()->where('status', Kegiatans::STATUS_DONE)->count(),
            'photo_count' => KegiatanFoto::query()->count(),
            'active_program_count' => DonasiSetting::query()->where('is_active', true)->count(),
            'verified_donation_count' => DonasiTransaction::query()->where('status', DonasiTransaction::STATUS_VERIFIED)->count(),
        ];

        $latestPhotos = KegiatanFoto::query()
            ->with('kegiatan')
            ->latest('created_at')
            ->latest('id')
            ->limit(4)
            ->get();

        return view('welcome', compact('kegiatan', 'kegiatanTerdekat', 'homeStats', 'settings', 'latestPhotos'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use App\Models\DonasiSetting;
use App\Models\DonasiTransaction;
use App\Models\Kegiatans;
use App\Models\KegiatanFoto;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Throwable;

class PageController extends Controller
{
    public function kegiatan(Request $request)
    {
        $settings = SiteSetting::current();
        $query = Kegiatans::query()->withCount('fotos');

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        if ($request->filled('cari')) {
            $search = trim((string) $request->cari);
            $query->where(function ($builder) use ($search) {
                $builder->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $query->whereYear('tanggal', $request->filled('tahun') ? $request->tahun : now()->year);

        $insightSource = (clone $query)->get();
        $featuredKegiatan = (clone $query)
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->limit(3)
            ->get();

        $insights = [
            'total' => $insightSource->count(),
            'scheduled' => $insightSource->where('status', Kegiatans::STATUS_SCHEDULED)->count(),
            'done' => $insightSource->where('status', Kegiatans::STATUS_DONE)->count(),
            'photos' => (int) $insightSource->sum('fotos_count'),
        ];

        $kegiatan = $query
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->paginate(9)
            ->withQueryString();

        $routineSchedules = $settings->routine_schedules_resolved;

        return view('kegiatan.index', compact('kegiatan', 'insights', 'featuredKegiatan', 'routineSchedules', 'settings'));
    }

    public function tentang()
    {
        $settings = SiteSetting::current();

        return view('tentang.index', compact('settings'));
    }

    public function donasi(Request $request)
    {
        $settings = SiteSetting::current();
        $programModels = DonasiSetting::getPrograms();
        $programs = $programModels->map(fn(DonasiSetting $program) => $program->toLivePayload())->values();

        $requestedSlug = $request->string('program')->toString();

        $selectedProgram = $programs->first(
            fn(array $program) => $program['slug'] === $requestedSlug && $program['is_active']
        )
            ?? $programs->firstWhere('is_active', true)
            ?? $programs->first();

        $summary = $this->buildDonasiSummary($programModels);
        $recentVerifiedTransactions = DonasiTransaction::query()
            ->with('program')
            ->where('status', DonasiTransaction::STATUS_VERIFIED)
            ->latest('verified_at')
            ->latest('id')
            ->limit(4)
            ->get();

        return view('donasi.index', compact('programs', 'selectedProgram', 'summary', 'settings', 'recentVerifiedTransactions'));
    }

    public function donasiStore(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:donasi_settings,id',
            'nama_donatur' => 'required|string|max:100',
            'email' => 'required|email|max:120',
            'whatsapp' => 'required|string|max:30',
            'amount' => 'required|integer|min:10000',
            'catatan' => 'nullable|string|max:1000',
            'bukti_transfer' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'program_id.required' => 'Silakan pilih program donasi terlebih dahulu.',
            'program_id.exists' => 'Program donasi yang dipilih tidak valid.',
            'nama_donatur.required' => 'Nama donatur wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'amount.required' => 'Nominal donasi wajib diisi.',
            'amount.min' => 'Nominal minimal donasi adalah Rp 10.000.',
            'bukti_transfer.image' => 'Bukti transfer harus berupa gambar.',
            'bukti_transfer.mimes' => 'Format bukti transfer harus JPG, PNG, atau WebP.',
            'bukti_transfer.max' => 'Ukuran bukti transfer maksimal 3 MB.',
        ]);

        $program = DonasiSetting::query()->findOrFail($validated['program_id']);

        if (!$program->is_active) {
            throw ValidationException::withMessages([
                'program_id' => 'Program donasi yang dipilih sedang ditutup oleh admin dan belum bisa menerima donasi baru.',
            ]);
        }

        $proofPath = $request->hasFile('bukti_transfer')
            ? $request->file('bukti_transfer')->store('donasi-bukti', 'public')
            : null;

        $transaction = DonasiTransaction::query()->create([
            'donasi_setting_id' => $program->id,
            'nama_donatur' => $validated['nama_donatur'],
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'amount' => $validated['amount'],
            'catatan' => $validated['catatan'] ?? null,
            'bukti_transfer_path' => $proofPath,
            'status' => DonasiTransaction::STATUS_PENDING,
        ]);

        return redirect()
            ->route('donasi', ['program' => $program->slug])
            ->with('success_donation', [
                'message' => 'Konfirmasi donasi untuk program ' . $program->program_nama . ' berhasil dikirim.',
                'code' => $transaction->transaction_code,
                'note' => 'Simpan kode ini untuk mengecek status verifikasi donasi.',
            ]);
    }

    public function donasiStatus(Request $request)
    {
        $settings = SiteSetting::current();
        $transaction = null;
        $statusLookupError = null;

        if ($request->filled('kode')) {
            $code = strtoupper(trim((string) $request->kode));
            $transaction = DonasiTransaction::query()
                ->with('program')
                ->where('transaction_code', $code)
                ->when($request->filled('email'), fn($query) => $query->where('email', $request->email))
                ->first();

            if (!$transaction) {
                $statusLookupError = 'Kode transaksi tidak ditemukan. Pastikan kode dan email yang dimasukkan sudah benar.';
            }
        }

        return view('donasi.status', compact('transaction', 'statusLookupError', 'settings'));
    }

    public function donasiReport()
    {
        $settings = SiteSetting::current();
        $programs = DonasiSetting::getPrograms();
        $summary = $this->buildDonasiSummary($programs);

        $verifiedTransactions = DonasiTransaction::query()
            ->with('program')
            ->where('status', DonasiTransaction::STATUS_VERIFIED)
            ->latest('verified_at')
            ->latest('id')
            ->paginate(12);

        $verifiedTotal = (int) DonasiTransaction::query()
            ->where('status', DonasiTransaction::STATUS_VERIFIED)
            ->sum('amount');

        $pendingCount = DonasiTransaction::query()->pending()->count();

        return view('donasi.report', compact('programs', 'summary', 'verifiedTransactions', 'verifiedTotal', 'pendingCount', 'settings'));
    }

    public function donasiLive()
    {
        $programModels = DonasiSetting::getPrograms();

        return response()->json([
            'programs' => $programModels->map(fn(DonasiSetting $program) => $program->toLivePayload())->values(),
            'summary' => $this->buildDonasiSummary($programModels),
            'generated_at' => now()->toIso8601String(),
        ]);
    }

    public function contact()
    {
        $settings = SiteSetting::current();

        return view('contact.index', compact('settings'));
    }

    public function contactSend(Request $request)
    {
        $settings = SiteSetting::current();
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email',
            'whatsapp' => 'nullable|string|max:20',
            'topik'    => 'required|string',
            'pesan'    => 'required|string|min:10',
        ], [
            'nama.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'whatsapp.max'   => 'Nomor WhatsApp terlalu panjang.',
            'topik.required' => 'Silakan pilih topik pesan.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.min'      => 'Pesan terlalu pendek, minimal 10 karakter.',
        ]);

        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            return back()
                ->withInput()
                ->with('error', 'Pengiriman email belum aktif karena MAIL_MAILER masih memakai mode ' . config('mail.default') . '. Ubah konfigurasi SMTP di file .env terlebih dahulu.');
        }

        try {
            Mail::to($settings->contact_email ?: config('masjid.contact_email') ?: config('contact.recipient.address'))
                ->send(new ContactMessageMail($validated));
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Pesan belum berhasil dikirim ke email. Periksa konfigurasi SMTP di file .env lalu coba lagi.');
        }

        return redirect()->route('contact')
            ->with('success', 'Terima kasih, ' . $validated['nama'] . '! Pesan Anda berhasil dikirim ke email sekretariat masjid.');
    }

    public function galeri(Request $request)
    {
        $query = KegiatanFoto::query()->with('kegiatan');

        if ($request->filled('tipe')) {
            $query->whereHas('kegiatan', fn($builder) => $builder->where('tipe', $request->tipe));
        }

        if ($request->filled('cari')) {
            $search = trim((string) $request->cari);
            $query->whereHas('kegiatan', function ($builder) use ($search) {
                $builder->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $photos = $query
            ->latest('created_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $galleryStats = [
            'total_photos' => KegiatanFoto::query()->count(),
            'published_events' => Kegiatans::query()->has('fotos')->count(),
            'done_events' => Kegiatans::query()->where('status', Kegiatans::STATUS_DONE)->has('fotos')->count(),
        ];

        return view('galeri.index', compact('photos', 'galleryStats'));
    }

    public function jadwalRutin()
    {
        $settings = SiteSetting::current();
        $routineSchedules = $settings->routine_schedules_resolved;
        $upcomingKegiatan = Kegiatans::query()
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->limit(4)
            ->get();

        return view('rutin.index', compact('routineSchedules', 'upcomingKegiatan', 'settings'));
    }

    public function faq()
    {
        $settings = SiteSetting::current();
        $faqItems = $settings->faq_items_resolved;

        return view('faq.index', compact('faqItems', 'settings'));
    }

    private function buildDonasiSummary(Collection $programs): array
    {
        $totalTarget = (int) $programs->sum('target_amount');
        $totalCollected = (int) $programs->sum('collected_amount');
        $totalDonatur = (int) $programs->sum('donatur_count');
        $verifiedTransactions = DonasiTransaction::query()->where('status', DonasiTransaction::STATUS_VERIFIED)->count();

        return [
            'program_count' => $programs->count(),
            'active_count' => $programs->where('is_active', true)->count(),
            'target_total' => $totalTarget,
            'target_total_format' => DonasiSetting::formatRupiah($totalTarget),
            'collected_total' => $totalCollected,
            'collected_total_format' => DonasiSetting::formatRupiah($totalCollected),
            'donatur_total' => $totalDonatur,
            'donatur_total_format' => number_format($totalDonatur, 0, ',', '.'),
            'verified_transactions' => $verifiedTransactions,
        ];
    }
}

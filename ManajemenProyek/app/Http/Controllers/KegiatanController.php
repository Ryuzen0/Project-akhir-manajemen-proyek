<?php

namespace App\Http\Controllers;

use App\Models\Kegiatans;
use App\Models\KegiatanFoto;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    // ── Admin: list kegiatan ──────────────────────────────────
    public function index(Request $request)
    {
        $query = Kegiatans::query()->withCount('fotos');

        if ($request->filled('bulan')) $query->whereMonth('tanggal', $request->bulan);
        if ($request->filled('tahun')) $query->whereYear('tanggal', $request->tahun);
        if ($request->filled('tipe'))  $query->where('tipe', $request->tipe);
        if ($request->filled('cari'))  $query->where('nama', 'like', '%'.$request->cari.'%');
        if ($request->filled('status')) $query->where('status', $request->status);

        $data     = $query->orderBy('tanggal')->paginate(10)->withQueryString();
        $total    = Kegiatans::count();
        $bulanIni = Kegiatans::whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year)->count();
        $terlaksana = Kegiatans::where('status', Kegiatans::STATUS_DONE)->count();

        return view('admin.kegiatan.index', compact('data', 'total', 'bulanIni', 'terlaksana'));
    }

    // ── Admin: simpan kegiatan baru ──────────────────────────
    public function store(Request $request)
    {
        $request->merge([
            'waktu' => $this->normalizeWaktuInput($request->input('waktu')),
        ]);

        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'tanggal'   => 'required|date',
            'waktu'     => 'nullable|date_format:H:i',
            'tipe'      => 'required|in:sholat,pengajian,sosial,khusus',
            'deskripsi' => 'nullable|string',
        ]);
        // Status baru selalu scheduled
        $validated['status'] = Kegiatans::STATUS_SCHEDULED;

        Kegiatans::create($validated);

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan "'.$validated['nama'].'" berhasil ditambahkan!');
    }

    // ── Admin: form edit ─────────────────────────────────────
    public function edit(Kegiatans $kegiatan)
    {
        $kegiatan->load('fotos');
        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    // ── Admin: update kegiatan ───────────────────────────────
    public function update(Request $request, Kegiatans $kegiatan)
    {
        $request->merge([
            'waktu' => $this->normalizeWaktuInput($request->input('waktu')),
        ]);

        $validated = $request->validate([
            'nama'                => 'required|string|max:255',
            'tanggal'             => 'required|date',
            'waktu'               => 'nullable|date_format:H:i',
            'tipe'                => 'required|in:sholat,pengajian,sosial,khusus',
            'deskripsi'           => 'nullable|string',
            'status'              => 'required|in:scheduled,done,cancelled',
            'catatan_pelaksanaan' => 'nullable|string',
            'fotos'               => 'nullable|array|max:10',
            'fotos.*'             => 'image|mimes:jpg,jpeg,png,webp|max:3072',
            'captions'            => 'nullable|array',
            'captions.*'          => 'nullable|string|max:200',
            'hapus_foto'          => 'nullable|array',
            'hapus_foto.*'        => 'integer|exists:kegiatan_fotos,id',
        ], [
            'fotos.*.image'    => 'File harus berupa gambar.',
            'fotos.*.mimes'    => 'Format gambar: JPG, PNG, atau WebP.',
            'fotos.*.max'      => 'Ukuran foto maksimal 3 MB.',
            'fotos.max'        => 'Maksimal 10 foto per kegiatan.',
        ]);

        $kegiatan->update([
            'nama'                => $validated['nama'],
            'tanggal'             => $validated['tanggal'],
            'waktu'               => $validated['waktu'] ?? null,
            'tipe'                => $validated['tipe'],
            'deskripsi'           => $validated['deskripsi'] ?? null,
            'status'              => $validated['status'],
            'catatan_pelaksanaan' => $validated['catatan_pelaksanaan'] ?? null,
        ]);

        // Hapus foto yang dipilih admin
        if (!empty($validated['hapus_foto'])) {
            KegiatanFoto::whereIn('id', $validated['hapus_foto'])
                ->where('kegiatan_id', $kegiatan->id)
                ->get()
                ->each->delete();
        }

        // Upload foto baru
        if ($request->hasFile('fotos')) {
            $urutan = $kegiatan->fotos()->max('urutan') ?? 0;
            foreach ($request->file('fotos') as $i => $file) {
                $path = $file->store('kegiatan', 'public');
                $kegiatan->fotos()->create([
                    'path'    => $path,
                    'caption' => $validated['captions'][$i] ?? null,
                    'urutan'  => ++$urutan,
                ]);
            }
        }

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan "'.$kegiatan->nama.'" berhasil diperbarui!');
    }

    // ── Admin: hapus kegiatan ────────────────────────────────
    public function destroy(Kegiatans $kegiatan)
    {
        $nama = $kegiatan->nama;
        // Foto dihapus otomatis via model event (KegiatanFoto::deleting)
        $kegiatan->fotos->each->delete();
        $kegiatan->delete();

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan "'.$nama.'" berhasil dihapus.');
    }

    // ── Admin: hapus satu foto via AJAX ─────────────────────
    public function destroyFoto(KegiatanFoto $foto)
    {
        $foto->delete();
        return response()->json(['ok' => true]);
    }

    // ── Publik: detail kegiatan ──────────────────────────────
    public function show(Kegiatans $kegiatan)
    {
        $kegiatan->load('fotos');
        $settings = SiteSetting::current();

        return view('kegiatan.show', compact('kegiatan', 'settings'));
    }

    private function normalizeWaktuInput(?string $value): ?string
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

        return $value;
    }
}

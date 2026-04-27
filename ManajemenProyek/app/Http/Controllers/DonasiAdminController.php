<?php

namespace App\Http\Controllers;

use App\Models\DonasiSetting;
use App\Models\DonasiTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class DonasiAdminController extends Controller
{
    public function index()
    {
        $programs = DonasiSetting::getPrograms();

        $pendingTransactions = DonasiTransaction::query()
            ->with('program')
            ->pending()
            ->recent()
            ->get();

        $recentTransactions = DonasiTransaction::query()
            ->with('program')
            ->recent()
            ->limit(12)
            ->get();

        $summary = $this->buildSummary($programs);

        return view('admin.donasi.index', compact(
            'programs', 'summary', 'pendingTransactions', 'recentTransactions'
        ));
    }

    public function update(Request $request, DonasiSetting $program)
    {
        $validated = $request->validate([
            'program_nama'      => 'required|string|max:255',
            'program_deskripsi' => 'nullable|string',
            'icon'              => 'nullable|string|max:20',
            'target_amount'     => 'required|integer|min:1000',
            'collected_amount'  => 'required|integer|min:0',
            'donatur_count'     => 'required|integer|min:0',
            'sort_order'        => 'required|integer|min:1|max:99',
        ]);

        $validated['icon'] = filled($validated['icon'] ?? null) ? trim($validated['icon']) : '💚';

        $program->update($validated);

        return redirect()->route('admin.donasi.index')
            ->with('success', 'Program "'.$program->fresh()->program_nama.'" berhasil diperbarui. Progress otomatis '.$program->fresh()->persen.'%.');
    }

    // ── Toggle aktif/nonaktif ──────────────────────────────
    public function toggleActive(DonasiSetting $program)
    {
        $program->update(['is_active' => !$program->is_active]);

        $status = $program->fresh()->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.donasi.index')
            ->with('success', 'Program "'.$program->program_nama.'" berhasil '.$status.'. '.
                ($program->fresh()->is_active
                    ? 'Donatur kini bisa memilih program ini.'
                    : 'Donatur tidak bisa memilih program ini.')
            );
    }

    // ── Verifikasi transaksi ──────────────────────────────
    public function verifyTransaction(DonasiTransaction $transaction)
    {
        if ($transaction->status !== DonasiTransaction::STATUS_PENDING) {
            return redirect()->route('admin.donasi.index')
                ->with('error', 'Transaksi ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($transaction): void {
            $locked = DonasiTransaction::lockForUpdate()->findOrFail($transaction->id);
            if ($locked->status !== DonasiTransaction::STATUS_PENDING) return;

            $program = DonasiSetting::lockForUpdate()->findOrFail($locked->donasi_setting_id);
            $program->update([
                'collected_amount' => $program->collected_amount + $locked->amount,
                'donatur_count'    => $program->donatur_count + 1,
            ]);

            $locked->update([
                'status'      => DonasiTransaction::STATUS_VERIFIED,
                'verified_at' => now(),
                'verified_by' => Auth::id(),
                'rejected_at' => null,
            ]);
        });

        return redirect()->route('admin.donasi.index')
            ->with('success', 'Transaksi donasi berhasil diverifikasi dan progress program diperbarui.');
    }

    // ── Tolak transaksi ───────────────────────────────────
    public function rejectTransaction(DonasiTransaction $transaction)
    {
        if ($transaction->status !== DonasiTransaction::STATUS_PENDING) {
            return redirect()->route('admin.donasi.index')
                ->with('error', 'Transaksi ini sudah diproses sebelumnya.');
        }

        $transaction->update([
            'status'      => DonasiTransaction::STATUS_REJECTED,
            'rejected_at' => now(),
            'verified_at' => null,
            'verified_by' => null,
        ]);

        return redirect()->route('admin.donasi.index')
            ->with('success', 'Transaksi donasi ditandai sebagai ditolak.');
    }

    private function buildSummary(Collection $programs): array
    {
        $totalTarget    = (int) $programs->sum('target_amount');
        $totalCollected = (int) $programs->sum('collected_amount');
        $totalDonatur   = (int) $programs->sum('donatur_count');
        $pending        = DonasiTransaction::pending()->count();

        return [
            'program_count'          => $programs->count(),
            'active_count'           => $programs->where('is_active', true)->count(),
            'target_total_format'    => DonasiSetting::formatRupiah($totalTarget),
            'collected_total_format' => DonasiSetting::formatRupiah($totalCollected),
            'donatur_total'          => number_format($totalDonatur, 0, ',', '.'),
            'pending_transactions'   => $pending,
        ];
    }
}

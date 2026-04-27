<?php

namespace Tests\Feature;

use App\Models\DonasiSetting;
use App\Models\DonasiTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationProgramsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_donation_page_renders_program_options(): void
    {
        $response = $this->get(route('donasi'));

        $response->assertOk();
        $response->assertSee('Pilih Program yang Ingin Didukung');
        $response->assertSee('Renovasi & Pembangunan Masjid 2025');
        $response->assertSee('Perpustakaan Islam');
        $response->assertSee('Peralatan Dakwah');
    }

    public function test_live_endpoint_returns_program_progress_payload(): void
    {
        $response = $this->getJson(route('donasi.live'));

        $response->assertOk()
            ->assertJsonStructure([
                'programs' => [
                    '*' => [
                        'id',
                        'slug',
                        'name',
                        'description',
                        'icon',
                        'target_amount',
                        'collected_amount',
                        'donatur_count',
                        'persen',
                        'target_format',
                        'collected_format',
                        'status_label',
                        'is_active',
                    ],
                ],
                'summary' => [
                    'program_count',
                    'active_count',
                    'target_total',
                    'target_total_format',
                    'collected_total',
                    'collected_total_format',
                    'donatur_total',
                    'donatur_total_format',
                ],
            ]);

        $this->assertCount(6, $response->json('programs'));
    }

    public function test_admin_can_update_single_donation_program(): void
    {
        $user = User::factory()->admin()->create();
        $program = DonasiSetting::query()->ordered()->firstOrFail();

        $response = $this->actingAs($user)->put(route('admin.donasi.update', $program), [
            'program_id' => $program->id,
            'program_nama' => 'Renovasi Masjid Utama',
            'program_deskripsi' => 'Renovasi tahap utama untuk ruang ibadah dan serambi.',
            'icon' => '🕌',
            'target_amount' => 200000000,
            'collected_amount' => 100000000,
            'donatur_count' => 320,
            'sort_order' => 1,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.donasi.index'));

        $this->assertDatabaseHas('donasi_settings', [
            'id' => $program->id,
            'program_nama' => 'Renovasi Masjid Utama',
            'target_amount' => 200000000,
            'collected_amount' => 100000000,
            'icon' => '🕌',
            'sort_order' => 1,
        ]);
    }

    public function test_public_donor_can_submit_transaction_confirmation(): void
    {
        $program = DonasiSetting::query()->ordered()->firstOrFail();

        $response = $this->post(route('donasi.store'), [
            'program_id' => $program->id,
            'nama_donatur' => 'Ahmad Donatur',
            'email' => 'ahmad@example.com',
            'whatsapp' => '08123456789',
            'amount' => 150000,
            'catatan' => 'Transfer via BSI',
        ]);

        $response->assertRedirect(route('donasi', ['program' => $program->slug]));

        $this->assertDatabaseHas('donasi_transactions', [
            'donasi_setting_id' => $program->id,
            'nama_donatur' => 'Ahmad Donatur',
            'email' => 'ahmad@example.com',
            'amount' => 150000,
            'status' => DonasiTransaction::STATUS_PENDING,
        ]);
    }

    public function test_inactive_program_cannot_accept_public_transaction_confirmation(): void
    {
        $program = DonasiSetting::query()->ordered()->firstOrFail();
        $program->update(['is_active' => false]);

        $response = $this->from(route('donasi'))->post(route('donasi.store'), [
            'program_id' => $program->id,
            'nama_donatur' => 'Ahmad Donatur',
            'email' => 'ahmad@example.com',
            'whatsapp' => '08123456789',
            'amount' => 150000,
            'catatan' => 'Transfer via BSI',
        ]);

        $response->assertRedirect(route('donasi'));
        $response->assertSessionHasErrors('program_id');

        $this->assertDatabaseMissing('donasi_transactions', [
            'donasi_setting_id' => $program->id,
            'email' => 'ahmad@example.com',
            'amount' => 150000,
        ]);
    }

    public function test_admin_can_verify_transaction_and_program_progress_updates(): void
    {
        $user = User::factory()->admin()->create();
        $program = DonasiSetting::query()->ordered()->firstOrFail();

        $startingCollected = $program->collected_amount;
        $startingDonatur = $program->donatur_count;

        $transaction = DonasiTransaction::query()->create([
            'donasi_setting_id' => $program->id,
            'nama_donatur' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'whatsapp' => '08129876543',
            'amount' => 225000,
            'catatan' => 'Transfer malam hari',
            'status' => DonasiTransaction::STATUS_PENDING,
        ]);

        $response = $this->actingAs($user)
            ->patch(route('admin.donasi.verify', $transaction));

        $response->assertRedirect(route('admin.donasi.index'));

        $this->assertDatabaseHas('donasi_transactions', [
            'id' => $transaction->id,
            'status' => DonasiTransaction::STATUS_VERIFIED,
        ]);

        $this->assertDatabaseHas('donasi_settings', [
            'id' => $program->id,
            'collected_amount' => $startingCollected + 225000,
            'donatur_count' => $startingDonatur + 1,
        ]);
    }

    public function test_non_admin_user_cannot_access_admin_donation_panel(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.donasi.index'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}

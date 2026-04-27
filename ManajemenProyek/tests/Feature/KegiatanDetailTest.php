<?php

namespace Tests\Feature;

use App\Models\Kegiatans;
use App\Models\KegiatanFoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KegiatanDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_can_view_kegiatan_detail_with_status_and_photos(): void
    {
        $kegiatan = Kegiatans::query()->create([
            'nama' => 'Bakti Sosial Ramadhan',
            'tanggal' => '2026-04-12',
            'waktu' => '09:00',
            'tipe' => 'sosial',
            'deskripsi' => 'Kegiatan berbagi paket kebutuhan pokok untuk warga sekitar masjid.',
            'status' => Kegiatans::STATUS_DONE,
            'catatan_pelaksanaan' => 'Acara berjalan lancar dan dihadiri puluhan relawan.',
        ]);

        KegiatanFoto::query()->create([
            'kegiatan_id' => $kegiatan->id,
            'path' => 'kegiatan/bakti-sosial-1.jpg',
            'caption' => 'Pembagian paket sembako kepada warga',
            'urutan' => 1,
        ]);

        $response = $this->get(route('kegiatan.show', $kegiatan));

        $response->assertOk()
            ->assertSee('Bakti Sosial Ramadhan')
            ->assertSee('Terlaksana')
            ->assertSee('Catatan Pelaksanaan')
            ->assertSee('Pembagian paket sembako kepada warga')
            ->assertSee('Foto Kegiatan');
    }

    public function test_only_admin_can_access_kegiatan_edit_page_for_photo_management(): void
    {
        $kegiatan = Kegiatans::query()->create([
            'nama' => 'Kajian Tafsir',
            'tanggal' => '2026-04-20',
            'waktu' => '19:30',
            'tipe' => 'pengajian',
            'deskripsi' => 'Kajian tafsir mingguan ba\'da Isya.',
            'status' => Kegiatans::STATUS_SCHEDULED,
        ]);

        $user = User::factory()->create();
        $response = $this->actingAs($user)->get(route('admin.kegiatan.edit', $kegiatan));

        $response->assertRedirect(route('login'));
        $this->assertGuest();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->get(route('admin.kegiatan.edit', $kegiatan))
            ->assertOk();
    }
}

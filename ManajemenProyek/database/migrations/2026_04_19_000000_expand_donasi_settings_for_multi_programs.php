<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donasi_settings', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('id');
            $table->string('icon', 20)->nullable()->after('program_deskripsi');
            $table->string('card_color', 20)->nullable()->after('icon');
            $table->string('accent_color', 20)->nullable()->after('card_color');
            $table->unsignedInteger('sort_order')->default(0)->after('is_active');
        });

        $defaults = $this->defaultPrograms();
        $now = now();
        $existingPrograms = DB::table('donasi_settings')->orderBy('id')->get();

        if ($existingPrograms->isEmpty()) {
            DB::table('donasi_settings')->insert(
                collect($defaults)->map(fn (array $program) => $program + [
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all()
            );
        } else {
            $primaryProgram = $existingPrograms->first();
            $primaryDefault = $defaults[0];

            DB::table('donasi_settings')
                ->where('id', $primaryProgram->id)
                ->update([
                    'slug' => $primaryDefault['slug'],
                    'icon' => $primaryDefault['icon'],
                    'card_color' => $primaryDefault['card_color'],
                    'accent_color' => $primaryDefault['accent_color'],
                    'sort_order' => 1,
                    'program_nama' => $primaryProgram->program_nama ?: $primaryDefault['program_nama'],
                    'program_deskripsi' => $primaryProgram->program_deskripsi ?: $primaryDefault['program_deskripsi'],
                    'updated_at' => $now,
                ]);

            foreach (array_slice($defaults, 1) as $program) {
                DB::table('donasi_settings')->insert($program + [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $fallbackDefault = $defaults[array_key_last($defaults)];

        foreach (DB::table('donasi_settings')->orderBy('sort_order')->orderBy('id')->get() as $index => $program) {
            $default = $defaults[$index] ?? $fallbackDefault;
            $baseSlug = Str::slug($program->program_nama ?: 'program-donasi') ?: 'program-donasi';
            $slug = $baseSlug;
            $suffix = 2;

            while (
                DB::table('donasi_settings')
                    ->where('slug', $slug)
                    ->where('id', '!=', $program->id)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $suffix;
                $suffix++;
            }

            DB::table('donasi_settings')
                ->where('id', $program->id)
                ->update([
                    'slug' => $slug,
                    'icon' => $program->icon ?: $default['icon'],
                    'card_color' => $program->card_color ?: $default['card_color'],
                    'accent_color' => $program->accent_color ?: $default['accent_color'],
                    'sort_order' => $program->sort_order ?: ($index + 1),
                    'updated_at' => $now,
                ]);
        }

        Schema::table('donasi_settings', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('donasi_settings', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'slug',
                'icon',
                'card_color',
                'accent_color',
                'sort_order',
            ]);
        });
    }

    private function defaultPrograms(): array
    {
        return [
            [
                'slug' => 'renovasi-masjid',
                'program_nama' => 'Renovasi Masjid',
                'program_deskripsi' => 'Perluasan kapasitas dan perbaikan fasilitas ibadah agar semakin nyaman.',
                'icon' => '🏗️',
                'card_color' => '#e8f5f0',
                'accent_color' => '#1F7A63',
                'target_amount' => 150000000,
                'collected_amount' => 97500000,
                'donatur_count' => 248,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'perpustakaan-islam',
                'program_nama' => 'Perpustakaan Islam',
                'program_deskripsi' => 'Pengadaan buku-buku Islam dan Al-Quran untuk jamaah dan santri TPQ.',
                'icon' => '📚',
                'card_color' => '#fff7e6',
                'accent_color' => '#d97706',
                'target_amount' => 60000000,
                'collected_amount' => 24000000,
                'donatur_count' => 94,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'operasional-masjid',
                'program_nama' => 'Operasional Masjid',
                'program_deskripsi' => 'Listrik, air, kebersihan, dan kebutuhan harian agar masjid tetap optimal.',
                'icon' => '💡',
                'card_color' => '#eff6ff',
                'accent_color' => '#2563eb',
                'target_amount' => 50000000,
                'collected_amount' => 40000000,
                'donatur_count' => 185,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'beasiswa-santri',
                'program_nama' => 'Beasiswa Santri',
                'program_deskripsi' => 'Membantu biaya pendidikan anak-anak kurang mampu di lingkungan masjid.',
                'icon' => '🎓',
                'card_color' => '#f5f3ff',
                'accent_color' => '#7c3aed',
                'target_amount' => 80000000,
                'collected_amount' => 24000000,
                'donatur_count' => 71,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'sosial-zakat',
                'program_nama' => 'Sosial & Zakat',
                'program_deskripsi' => 'Dana sosial untuk membantu warga yang membutuhkan di sekitar masjid.',
                'icon' => '🤲',
                'card_color' => '#fdf3e3',
                'accent_color' => '#c27a1d',
                'target_amount' => 70000000,
                'collected_amount' => 38500000,
                'donatur_count' => 133,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => 'peralatan-dakwah',
                'program_nama' => 'Peralatan Dakwah',
                'program_deskripsi' => 'Sistem sound, mic, dan peralatan teknis untuk kegiatan dakwah.',
                'icon' => '🔊',
                'card_color' => '#e0f2f1',
                'accent_color' => '#0f766e',
                'target_amount' => 40000000,
                'collected_amount' => 10000000,
                'donatur_count' => 52,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];
    }
};

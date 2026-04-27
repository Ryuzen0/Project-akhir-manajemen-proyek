<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasi_settings', function (Blueprint $table) {
            $table->id();
            $table->string('program_nama');
            $table->text('program_deskripsi')->nullable();
            $table->bigInteger('target_amount');
            $table->bigInteger('collected_amount')->default(0);
            $table->integer('donatur_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed data awal
        DB::table('donasi_settings')->insert([
            'program_nama'       => 'Renovasi & Pembangunan Masjid 2025',
            'program_deskripsi'  => 'Perluasan kapasitas jamaah, perbaikan fasilitas wudhu, dan renovasi interior masjid.',
            'target_amount'      => 150000000,
            'collected_amount'   => 78500000,
            'donatur_count'      => 248,
            'is_active'          => true,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('donasi_settings');
    }
};

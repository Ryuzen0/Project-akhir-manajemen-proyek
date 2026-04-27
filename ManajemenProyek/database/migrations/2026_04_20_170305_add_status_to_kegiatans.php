<?php
// ============================================================
// FILE 1: tambah kolom status ke tabel kegiatans
// ============================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            // Status: scheduled (belum), done (terlaksana), cancelled (tidak terlaksana)
            $table->enum('status', ['scheduled', 'done', 'cancelled'])->default('scheduled')->after('deskripsi');
            $table->text('catatan_pelaksanaan')->nullable()->after('status');
        });
    }
    public function down(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            $table->dropColumn(['status', 'catatan_pelaksanaan']);
        });
    }
};

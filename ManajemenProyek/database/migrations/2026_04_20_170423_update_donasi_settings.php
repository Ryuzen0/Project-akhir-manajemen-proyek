<?php
// ============================================================
// FILE 3: update donasi_settings (tambah kolom yang dipakai DonasiSetting.php terbaru)
// ============================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('donasi_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('donasi_settings', 'slug'))
                $table->string('slug')->unique()->nullable()->after('id');
            if (!Schema::hasColumn('donasi_settings', 'icon'))
                $table->string('icon', 20)->default('💚')->after('program_deskripsi');
            if (!Schema::hasColumn('donasi_settings', 'card_color'))
                $table->string('card_color', 20)->default('#e8f5f0')->after('icon');
            if (!Schema::hasColumn('donasi_settings', 'accent_color'))
                $table->string('accent_color', 20)->default('#1F7A63')->after('card_color');
            if (!Schema::hasColumn('donasi_settings', 'sort_order'))
                $table->integer('sort_order')->default(1)->after('is_active');
        });
    }
    public function down(): void {
        Schema::table('donasi_settings', function (Blueprint $table) {
            $table->dropColumn(['slug','icon','card_color','accent_color','sort_order']);
        });
    }
};

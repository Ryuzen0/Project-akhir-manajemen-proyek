<?php
// ============================================================
// FILE 4: tabel donasi_transactions (jika belum ada)
// ============================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('donasi_transactions')) return;

        Schema::create('donasi_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donasi_setting_id')->constrained('donasi_settings')->cascadeOnDelete();
            $table->string('nama_donatur');
            $table->string('email');
            $table->string('whatsapp', 30)->nullable();
            $table->bigInteger('amount');
            $table->text('catatan')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamp('verified_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('donasi_transactions');
    }
};

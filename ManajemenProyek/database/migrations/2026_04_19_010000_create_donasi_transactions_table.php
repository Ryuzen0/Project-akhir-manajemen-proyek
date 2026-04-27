<?php

use App\Models\DonasiTransaction;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasi_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donasi_setting_id')->constrained('donasi_settings')->cascadeOnDelete();
            $table->string('nama_donatur');
            $table->string('email');
            $table->string('whatsapp', 30);
            $table->unsignedBigInteger('amount');
            $table->text('catatan')->nullable();
            $table->string('status', 20)->default(DonasiTransaction::STATUS_PENDING);
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasi_transactions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donasi_transactions', function (Blueprint $table) {
            $table->string('transaction_code', 40)->nullable()->after('donasi_setting_id');
            $table->string('bukti_transfer_path')->nullable()->after('catatan');
        });

        Schema::table('donasi_transactions', function (Blueprint $table) {
            $table->unique('transaction_code');
        });
    }

    public function down(): void
    {
        Schema::table('donasi_transactions', function (Blueprint $table) {
            $table->dropUnique(['transaction_code']);
            $table->dropColumn(['transaction_code', 'bukti_transfer_path']);
        });
    }
};

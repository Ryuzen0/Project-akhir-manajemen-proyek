<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('contact_person_name', 120)->nullable()->after('whatsapp_number');
            $table->string('contact_email', 160)->nullable()->after('contact_person_name');
        });

        DB::table('site_settings')
            ->whereNull('contact_person_name')
            ->update(['contact_person_name' => 'Rizky Kurniawan']);

        DB::table('site_settings')
            ->whereNull('contact_email')
            ->update(['contact_email' => 'masjidalhijrah.rw052@gmail.com']);

        DB::table('site_settings')
            ->whereIn('whatsapp_number', ['6281234567890', '081234567890'])
            ->orWhereNull('whatsapp_number')
            ->update(['whatsapp_number' => '0815-8232-202']);
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['contact_person_name', 'contact_email']);
        });
    }
};

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@masjid.id'],
            [
                'name'              => 'Admin Masjid',
                'email'             => 'admin@masjid.id',
                'password'          => Hash::make('masjidalhijrah18042025'),
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );

        $this->command->info('✅ Akun admin berhasil dibuat!');
        $this->command->line('   Email   : admin@masjid.id');
        $this->command->line('   Password: masjidalhijrah18042025');
        $this->command->warn('   ⚠️  Segera ganti password setelah login pertama!');
    }
}

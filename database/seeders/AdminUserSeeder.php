<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat/menimpa akun admin default agar bisa login.
     */
    public function run(): void
    {
        // Akun admin: email & password bisa kamu ubah nanti di UI
        User::updateOrCreate(
            ['email' => 'admin@rezananda.site'], // kunci unik
            [
                'name'              => 'Administrator',
                'password'          => Hash::make('Admin!123'), // PENTING: di-hash
                'email_verified_at' => now(),                   // tandai terverifikasi
            ]
        );
    }
}

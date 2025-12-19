<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // ubah email/password di sini sesuai kamu mau
        $email = 'superadmin@acpanggilan.com';

        $user = User::where('email', $email)->first();

        if (!$user) {
            User::create([
                'nama' => 'Super Admin',
                'email' => $email,
                'password' => Hash::make('superadmin123'),
                'role' => 'super_admin',
                'no_hp' => '080000000000',
                'alamat' => 'Kantor ACPanggilan',
            ]);
        } else {
            // kalau sudah ada user email ini, jadikan super_admin
            $user->update([
                'role' => 'super_admin',
            ]);
        }
    }
}

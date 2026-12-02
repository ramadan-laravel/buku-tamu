<?php
namespace Database\Seeders;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate(['name' => 'Admin TU', 'email' => 'admin@sekolah.test', 'role' => 'admin', 'password' => Hash::make('password')]);
        User::forceCreate(['name' => 'Petugas Piket', 'email' => 'piket@sekolah.test', 'role' => 'petugas', 'password' => Hash::make('password')]);

        Staff::insert([
            ['nama' => 'Kepala Sekolah', 'jabatan' => 'Kepala Sekolah', 'whatsapp' => null, 'email' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Tata Usaha', 'jabatan' => 'TU', 'whatsapp' => null, 'email' => null, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Guru (isi nama guru)', 'jabatan' => 'Guru', 'whatsapp' => null, 'email' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Administrator
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sistem.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'active' => true,
        ]);
        
        // Kepala Sekolah
        User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'kepsek@sistem.com',
            'password' => Hash::make('password'),
            'role' => 'kepala_sekolah',
            'nip' => '123456789',
            'nuptk' => '9876543210',
            'active' => true,
        ]);
        
        // Guru Mata Pelajaran
        User::create([
            'name' => 'Guru Mata Pelajaran',
            'email' => 'guru@sistem.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'nip' => '987654321',
            'nuptk' => '1234567890',
            'phone' => '08123456789',
            'active' => true,
        ]);
        
        // Wali Kelas
        User::create([
            'name' => 'Wali Kelas',
            'email' => 'wali@sistem.com',
            'password' => Hash::make('password'),
            'role' => 'wali_kelas',
            'nip' => '456789123',
            'nuptk' => '5678901234',
            'phone' => '08234567890',
            'active' => true,
        ]);
        
        // Siswa
        User::create([
            'name' => 'Siswa Contoh',
            'email' => 'siswa@sistem.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'phone' => '08345678901',
            'active' => true,
        ]);
    }
}

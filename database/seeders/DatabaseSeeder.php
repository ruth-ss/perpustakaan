<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create admin user
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@perpustakaan.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create anggota user
        \App\Models\User::create([
            'name' => 'Anggota',
            'email' => 'anggota@perpustakaan.com',
            'password' => bcrypt('password'),
            'role' => 'anggota',
        ]);

        // Create sample anggota
        \App\Models\Anggota::create([
            'no_anggota' => 'A001',
            'nama' => 'Budi Santoso',
            'tanggal_lahir' => '2001-05-21',
            'stock' => 2,
        ]);

        // Create sample buku
        \App\Models\Buku::create([
            'judul' => 'Laskar Pelangi',
            'penerbit' => 'Bentang',
            'dimensi' => '15x20 cm',
            'stock' => 5,
        ]);

        \App\Models\Buku::create([
            'judul' => 'Belajar Laravel',
            'penerbit' => 'Informatika',
            'dimensi' => '14x21 cm',
            'stock' => 7,
        ]);
    }
}

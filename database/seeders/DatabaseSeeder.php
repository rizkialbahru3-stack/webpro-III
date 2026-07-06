<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@admin.com',
            'role' => '1',
            'status' => 1,
            'hp' => '0812345678901',
            'password' => bcrypt('123'),
        ]);
        User::create([
            'nama' => 'Sopian Aji',
            'email' => 'sopianaji@admin.com',
            'role' => '0',
            'status' => 1,
            'hp' => '0812345678902',
            'password' => bcrypt('P@55word'),
        ]);


        #data kategori
        Kategori::create([
            'nama_kategori' => 'Arabica Beans',
        ]);
        Kategori::create([
            'nama_kategori' => 'Robusta Beans',
        ]);
        Kategori::create([
            'nama_kategori' => 'Blend Beans',
        ]);
        Kategori::create([
            'nama_kategori' => 'Single Origin Beans',
        ]);
        Kategori::create([
            'nama_kategori' => 'Alat Seduh',
        ]);
    }
}

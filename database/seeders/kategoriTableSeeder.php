<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class kategoriTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        kategori::create(['nama' => 'Makanan']);
        kategori::create(['nama' => 'Perlengkapan Rumah Tangga']);
        kategori::create(['nama' => 'Alat Belajar']);
    }
}

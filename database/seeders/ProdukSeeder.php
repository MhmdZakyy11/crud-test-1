<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{Kategori, Produk};

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $elektronik = Kategori::create([
            'NamaKategori' => 'elektronik',
        ]);
        $aksesoris = Kategori::create([
            'NamaKategori' => 'aksesoris',
        ]);
        Produk::create([
            'KodeProduk' => 'L4pt0p 4suyy',
            'NamaProduk' => 'Laptop Asuyy',
            'Deskripsi' => 'Laptop gaming',
            'HargaProduk' => 15000000,
            'StokProduk' => 50,
            'KategoriId' => $elektronik->KategoriId,
        ]);
        Produk::create([
            'KodeProduk' => 'M0us3 M1k13',
            'NamaProduk' => 'Mouse Mikie',
            'HargaProduk' => 100000,
            'Deskripsi' => 'Mouse Bau',
            'StokProduk' => 25,
            'KategoriId' => $aksesoris->KategoriId,
        ]);
        Produk::create([
            'KodeProduk' => 'Kurs1 D3p3uy',
            'NamaProduk' => 'Kursi Depeuy',
            'HargaProduk' => 100000,
            'Deskripsi' => 'Kursi Orang Peuy',
            'StokProduk' => 25,
            'KategoriId' => $aksesoris->KategoriId,
        ]);
    }
}

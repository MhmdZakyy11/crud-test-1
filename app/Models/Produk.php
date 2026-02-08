<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;

class Produk extends Model
{
    protected $table = 'produks';
    protected $primaryKey = 'ProdukId';
    protected $fillable = [
        'KodeProduk',
        'NamaProduk',
        'Deskripsi',
        'HargaProduk',
        'StokProduk',
        'KategoriId',
        'Gambar',
    ];

    protected $casts = [
        'HargaProduk' => 'decimal:2',
        'StokProduk' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function kategori(): BelongsTo{

        return $this->belongsTo(Kategori::class, 'KategoriId');
    }
}

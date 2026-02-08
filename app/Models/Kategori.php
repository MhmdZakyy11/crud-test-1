<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Produk;

class Kategori extends Model
{
    protected $table = 'kategories';
    protected $primaryKey = 'KategoriId';
    protected $fillable = [
        'NamaKategori'
    ];

    public function produks(){
        return $this->hasMany(Produk::class, 'KategoriId');
    }
}

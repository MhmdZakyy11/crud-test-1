<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $table = 'produk_tags';
    protected $primaryKey = 'TagId';
    public function produk(){
        return $this->belongsToMany(Produk::class, 'produk_tags', 'TagId', 'ProdukId');
    }
}

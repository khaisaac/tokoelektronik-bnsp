<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'thumbnail',
        'produk',
        'kategori',
        'harga',
    ];
    
    public function getHargaRupiahAttribute(): string
    {
        return 'Rp. ' . number_format($this->harga, 0, ',', '.');
    }
}

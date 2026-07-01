<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'nama_produk',
        'harga',
        'stok',
        'gambar'
    ];

    public function category()
    {
        return $this->belongsTo(category::class);
    }
}
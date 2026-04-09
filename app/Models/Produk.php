<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $fillable = ['id_kategori', 'nama_produk', 'images', 'deskripsi_utama', 'deskripsi', 'stok', 'harga_before', 'harga_after', 'flashsale', 'status'];
    protected $keyType = 'string';
}

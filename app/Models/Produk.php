<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Produk extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'produk'; 
    
    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'tgl_masuk',
        'harga',
        'quantity',
        'produk_description_short',
        'produk_description_long',
        'tag_id',
    ];
    
    public function categories(){
        return $this->belongsToMany(Category::class, 'produks_categories');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;

class produk extends Model
{
    protected $guarded = ['id','created_at','upadated_at'];
    protected $fillable = ['nama', 'id_kategori', 'qty', 'harga_beli', 'harga_jual'];
    public function kategori()
    {
    return $this->belongsTo(Kategori::class, 'id_kategori');
    }
}

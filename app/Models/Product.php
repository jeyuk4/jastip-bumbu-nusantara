<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Hak akses kolom yang diizinkan untuk diisi secara langsung (Mass Assignment)
    protected $fillable = [
        'nama_bumbu',
        'harga',
        'berat_gram',
    ];

    // Relasi: Setiap Product dapat memiliki banyak Order
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}

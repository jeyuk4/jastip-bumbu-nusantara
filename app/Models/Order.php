<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Menyesuaikan dengan kolom yang tersisa di tabel orders
    protected $fillable = [
        'nama_pemesan',
        'no_wa',
        'total_bayar',
        'status'
    ];

    // Relasi: 1 Order memiliki banyak OrderItem (Isi Keranjang)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
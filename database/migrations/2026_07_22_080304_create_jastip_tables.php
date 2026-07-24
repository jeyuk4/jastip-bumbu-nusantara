<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel products (Bumbu) - Tidak berubah
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bumbu');
            $table->integer('harga');
            $table->integer('berat_gram');
            $table->timestamps();
        });

        // 2. Tabel orders (Pesanan Utama)
        // Sekarang hanya menyimpan informasi pembeli dan grand total
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemesan');
            $table->string('no_wa');
            $table->integer('total_bayar'); // Total gabungan seluruh bumbu di keranjang
            $table->timestamps();
        });

        // 3. Tabel order_items (Isi Keranjang / Detail Pesanan)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('jumlah');
            $table->integer('harga_satuan');
            $table->integer('subtotal'); // jumlah * harga_satuan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Drop tabel harus berurutan dari yang memiliki foreign key (anak) ke induk
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
    }
};
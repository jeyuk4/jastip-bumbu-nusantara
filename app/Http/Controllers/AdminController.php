<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class AdminController extends Controller
{
    //menampilkan halaman admin/daftar-pesanan
    public function pesanan()
    {
        // Mengambil semua data pesanan dari tabel orders berdasarkan yang terbaru
        $orders = Order::with('items.product')->latest()->get();
        return view('admin.pesanan', compact('orders'));
    }
    // 2. Mengubah Status Pesanan
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'status' => $request->status
        ]);
        
        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    // 3. Menampilkan Halaman Manajemen Produk
    public function produk()
    {
        $bumbus = Product::latest()->get();
        return view('admin.produk', compact('bumbus'));
    }
    // 4. Proses Simpan Produk Baru
 public function tambahProduk(Request $request)
 {
     $request->validate([
         'nama_bumbu' => 'required|string|max:255',
         'harga' => 'required|integer|min:0',
         'berat_gram' => 'required|integer|min:1',
         'image'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Maksimal ukuran 2MB
     ]);

    $imagePath = null;
// Jika admin mengunggah file gambar
if ($request->hasFile('image')) {
    $imagePath = $request->file('image')->store('products', 'public');
}

// Simpan dengan mencocokkan nama kolom database kamu yang sebenarnya
Product::create([
    'nama_bumbu' => $request->nama_bumbu,
    'harga'      => $request->harga,
    'berat_gram' => $request->berat_gram,
    'image'      => $imagePath, // Masukkan path gambar di sini
]);

     return redirect()->back()->with('success', 'Bumbu baru berhasil ditambahkan ke katalog!');
 }
 // 5. Proses Menghapus Produk
    public function hapusProduk($id)
    {
        $bumbu = Product::findOrFail($id);
        $bumbu->delete();
        
        return redirect()->back()->with('success', 'Bumbu berhasil dihapus dari katalog!');
    }
}

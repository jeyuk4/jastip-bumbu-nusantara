<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem; // Wajib di-import untuk tabel detail pesanan

class JastipController extends Controller
{
    // --- FUNGSI LOGIN PELANGGAN ---
    public function formLogin()
    {
        // Jika sudah login, langsung lempar ke katalog
        if(session()->has('pelanggan')) {
            return redirect('/');
        }
        return view('login');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20'
        ]);

        // Simpan data ke session dengan nama 'pelanggan'
        session()->put('pelanggan', [
            'nama' => $request->nama_pemesan,
            'wa' => $request->no_wa
        ]);

        return redirect('/')->with('success', 'Selamat datang, ' . $request->nama_pemesan . '!');
    }

    public function logout()
    {
        session()->forget('pelanggan');
        session()->forget('keranjang'); // Kosongkan keranjang juga saat logout
        return redirect('/login');
    }
    // -----------------------------
    // 1. Halaman utama katalog
    public function index()
    {
        // Cek apakah ada session pelanggan. Jika tidak, lempar ke halaman login
        if(!session()->has('pelanggan')) {
            return redirect('/login');
        }

        $bumbus = Product::all();
        return view('katalog', compact('bumbus'));
    }

    // 2. Menambahkan bumbu ke memori keranjang (Session)
    public function tambahKeranjang($id)
    {
        $bumbu = Product::findOrFail($id);
        $keranjang = session()->get('keranjang', []);

        // Jika bumbu sudah ada di keranjang, tambah jumlahnya +1
        if(isset($keranjang[$id])) {
            $keranjang[$id]['jumlah']++;
        } else {
            // Jika belum ada, masukkan data bumbu baru ke array keranjang
            $keranjang[$id] = [
                "nama_bumbu" => $bumbu->nama_bumbu,
                "jumlah" => 1,
                "harga" => $bumbu->harga,
                "berat_gram" => $bumbu->berat_gram
            ];
        }

        session()->put('keranjang', $keranjang);
        return redirect('/')->with('success', $bumbu->nama_bumbu . ' berhasil ditambahkan ke keranjang!');
    }

    // 3. Halaman melihat isi keranjang & Form Checkout
    public function keranjang()
    {
        $keranjang = session()->get('keranjang', []);
        $total_bayar = 0;
        
        foreach($keranjang as $item) {
            $total_bayar += $item['harga'] * $item['jumlah'];
        }

        return view('keranjang', compact('keranjang', 'total_bayar'));
    }

    // 4. Menghapus bumbu dari keranjang
    public function hapusKeranjang($id)
    {
        $keranjang = session()->get('keranjang');
        
        if(isset($keranjang[$id])) {
            unset($keranjang[$id]);
            session()->put('keranjang', $keranjang);
        }
        
        return redirect()->back()->with('success', 'Bumbu dihapus dari keranjang!');
    }

    // 5. Proses Checkout (Pindah dari Session ke Database)
    public function prosesCheckout(Request $request)
    {
        $keranjang = session()->get('keranjang', []);
        
        if(empty($keranjang)) {
            return redirect('/')->with('error', 'Keranjang Anda masih kosong!');
        }

        // Validasi data pembeli
        $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20'
        ]);

        // Hitung grand total
        $total_bayar = 0;
        foreach($keranjang as $item) {
            $total_bayar += $item['harga'] * $item['jumlah'];
        }

        // A. Simpan data pembeli ke tabel orders
        $order = Order::create([
            'nama_pemesan' => $request->nama_pemesan,
            'no_wa' => $request->no_wa,
            'total_bayar' => $total_bayar,
        ]);

        // B. Simpan rincian bumbu ke tabel order_items
        foreach($keranjang as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'jumlah' => $item['jumlah'],
                'harga_satuan' => $item['harga'],
                'subtotal' => $item['harga'] * $item['jumlah'],
            ]);
        }

        // C. Kosongkan session keranjang karena sudah selesai dipesan
        session()->forget('keranjang');

        // Arahkan ke halaman pembayaran
        return redirect('/pembayaran/' . $order->id);
    }

    // 6. Halaman Pembayaran
    public function pembayaran($id)
    {
        // Ambil data order beserta relasi tabel order_items dan products
        $order = Order::with('items.product')->findOrFail($id);
        return view('pembayaran', compact('order'));
    }
    // 7. Mengubah jumlah bumbu di dalam keranjang
    public function updateKeranjang(Request $request, $id)
    {
        $keranjang = session()->get('keranjang');
        
        // Memastikan bumbunya ada di keranjang dan input jumlahnya valid (minimal 1)
        if(isset($keranjang[$id]) && $request->jumlah > 0) {
            $keranjang[$id]['jumlah'] = $request->jumlah;
            session()->put('keranjang', $keranjang);
            return redirect()->back()->with('success', 'Jumlah bumbu berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Gagal memperbarui jumlah.');
    }
    // 8. Halaman Pelacakan Pesanan Pelanggan (Tahap 2)
    public function pesananSaya()
    {
        // Cek apakah belum login
        if(!session()->has('pelanggan')) {
            return redirect('/login');
        }

        $pelanggan = session('pelanggan');
        
        // Cari pesanan berdasarkan nama dan no WA yang ada di session login
        $orders = Order::with('items.product')
                    ->where('nama_pemesan', $pelanggan['nama'])
                    ->where('no_wa', $pelanggan['wa'])
                    ->latest() // Urutkan dari yang paling baru
                    ->get();

        return view('pesanan-saya', compact('orders'));
    }
}
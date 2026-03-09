<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutCon extends Controller
{
    /**
     * Show the checkout page (POST /checkout)
     * Receives selected items from the cart form on the home page.
     */
    public function index(Request $request)
    {
        if (!Auth::check() || Auth::user()->role === 'Admin') {
            return redirect('/');
        }

        $itemsJson = $request->input('items');
        if (!$itemsJson) {
            return redirect('/')->with('error', 'Pilih minimal satu item untuk checkout.');
        }

        $selectedItems = json_decode($itemsJson, true);

        // Enrich data from DB to ensure prices are accurate
        $items = [];
        $total = 0;
        foreach ($selectedItems as $item) {
            $produk = Produk::find($item['id']);
            if ($produk) {
                $itemTotal = $produk->harga * $item['qty'];
                $items[] = [
                    'id'    => $produk->id,
                    'nama'  => $produk->nama,
                    'tipe'  => $produk->tipe,
                    'harga' => $produk->harga,
                    'image' => asset('storage/' . $produk->image),
                    'qty'   => $item['qty'],
                    'total' => $itemTotal
                ];
                $total += $itemTotal;
            }
        }

        if (empty($items)) {
            return redirect('/')->with('error', 'Produk tidak ditemukan.');
        }

        return view('checkout', compact('items', 'total'));
    }

    /**
     * Process the checkout (POST /checkout/process)
     */
    public function process(Request $request)
    {
        if (!Auth::check() || Auth::user()->role === 'Admin') {
            return redirect('/');
        }

        $request->validate([
            'items' => 'required|string',
            'nama_penerima' => 'required|string|max:255',
            'alamat' => 'required|string|max:1000',
            'telepon' => 'required|string|max:20',
        ]);

        $cartItems = json_decode($request->input('items'), true);
        $checkedOutIds = [];

        if (empty($cartItems)) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $kodeGrup = 'ORD-' . strtoupper(Str::random(8)) . '-' . now()->format('YmdHis');

        foreach ($cartItems as $item) {
            $produk = Produk::find($item['id']);
            if (!$produk) continue;

            Pembelian::create([
                'kode_pembelian' => $kodeGrup,
                'produk_id'      => $produk->id,
                'banyak'         => (int) $item['qty'],
                'bayar'          => $produk->harga * (int) $item['qty'],
                'user_id'        => Auth::id(),
                'status'         => 'Verifikasi',
                'nama_penerima'  => $request->input('nama_penerima'),
                'telepon'        => $request->input('telepon'),
                'alamat'         => $request->input('alamat'),
                'catatan'        => $request->input('catatan'),
            ]);

            $checkedOutIds[] = $produk->id;
        }

        return redirect('/')->with([
            'checkout_success' => 'Pesanan berhasil dibuat! Kode: ' . $kodeGrup,
            'checked_out_ids' => $checkedOutIds
        ]);
    }
}

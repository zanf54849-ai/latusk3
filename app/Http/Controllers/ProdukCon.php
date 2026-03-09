<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Keranjang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProdukCon extends Controller
{
    public function home()
    {
        $produk = Produk::all();
        return view('utama', compact('produk'));
    }


    public function addKeranjang(Request $request)
    {
        $produk = Produk::find($request->produk_id);
        if (!$produk) {
            return back()->with('error', 'Produk tidak ditemukan');
        }

        $user = Auth::user();
        if (!$user) {
            return redirect('/login')->with('error', 'Anda harus login terlebih dahulu');
        }

        // Cek apakah produk sudah ada di keranjang
        $keranjang = Keranjang::where('user_id', $user->id)
            ->where('produk_id', $produk->id)
            ->first();

        if ($keranjang) {
            // Jika sudah ada, update quantity
            $keranjang->jumlah += $request->jumlah;
            $keranjang->save();
        } else {
            // Jika belum ada, insert baru
            Keranjang::create([
                'user_id' => $user->id,
                'produk_id' => $produk->id,
                'jumlah' => $request->jumlah,
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }
}

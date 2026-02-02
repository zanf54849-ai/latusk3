<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukCon extends Controller
{
    public function home()
    {
        $produk = Produk::all();
        return view('utama', compact('produk'));
    }
}

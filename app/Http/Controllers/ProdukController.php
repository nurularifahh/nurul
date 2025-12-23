<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function detail ($id)
    {
        $produk = \App\Models\Produk::find($id);
        return view('produk.detail', compact('produk'));
    }
}

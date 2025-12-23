<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class CartController extends Controller
{
    /**
     * Tampilkan halaman cart
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    /**
     * Tambah produk ke cart
     */
    public function add(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id'
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $cart = session()->get('cart', []);

        // Jika produk sudah ada → tambah quantity
        if (isset($cart[$produk->id])) {
            $cart[$produk->id]['quantity']++;
        } else {
            // Jika belum ada → tambahkan item baru
            $cart[$produk->id] = [
                'produk_id'   => $produk->id,
                'nama_barang' => $produk->nama_barang,
                'harga'       => $produk->harga,
                'quantity'    => 1,
                'image'       => $produk->getFirstMediaUrl('produk_images'),
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Update jumlah produk dalam cart
     */
    public function update(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'quantity'  => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->produk_id])) {
            $cart[$request->produk_id]['quantity'] = $request->quantity;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Keranjang berhasil diperbarui!');
    }

    /**
     * Hapus item dari cart
     */
    public function remove(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id'
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->produk_id])) {
            unset($cart[$request->produk_id]);
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang!');
    }

    /**
     * Kosongkan seluruh cart
     */
    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')
            ->with('success', 'Keranjang berhasil dikosongkan!');
    }
}

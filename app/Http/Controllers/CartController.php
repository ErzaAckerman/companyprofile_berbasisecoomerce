<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, $id)
{
    $product = Product::findOrFail($id);
    $quantity = $request->input('qty', 1);

    // Ambil data cart dari session
    $cart = session()->get('cart', []);

    // Jika produk sudah ada, tambahkan jumlahnya
    if (isset($cart[$id])) {
        $cart[$id]['quantity'] += $quantity;
    } else {
        $cart[$id] = [
            'name' => $product->name,
            'quantity' => $quantity,
            'price' => $product->price,
            'image' => $product->image,
        ];
    }

    session()->put('cart', $cart);
    return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
}


    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }


    public function checkoutPage()
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong!');
    }

    $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

    return view('checkout.index', compact('cart', 'total'));
}

}

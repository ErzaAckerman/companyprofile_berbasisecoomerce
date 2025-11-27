<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // Tampilkan halaman checkout (menggunakan session cart yang sudah ada)
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong!');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        // View: resources/views/checkout/index.blade.php
        return view('checkout.index', compact('cart', 'total'));
    }

    // Proses form checkout
    public function process(Request $request)
    {
        $request->validate([
    'nama' => 'required|string|max:255',
    'telepon' => 'required|string|max:50',
    'alamat' => 'required|string|max:1000',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong!');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        // --- Sederhana: simpan order ke session (contoh) ---
        // Jika kamu punya model Order, ganti bagian ini dengan penyimpanan ke DB.
        $orderId = uniqid('order_');

        $order = [
            'id' => $orderId,
            'alamat' => $request->input('alamat'),
            'telepon' => $request->input('telepon'),
            'items' => $cart,
            'total' => $total,
            'created_at' => now()->toDateTimeString(),
        ];

        // simpan di session.orders (array)
        $orders = session()->get('orders', []);
        $orders[$orderId] = $order;
        session()->put('orders', $orders);

        // kosongkan cart setelah proses checkout
        session()->forget('cart');

        // Redirect ke halaman sukses dengan id order
        return redirect()->route('checkout.success', $orderId)->with('success', 'Pesanan berhasil diproses!');
    }

    // Halaman sukses (tampilkan ringkasan order)
    public function success($orderId)
    {
        $orders = session()->get('orders', []);
        if (!isset($orders[$orderId])) {
            return redirect()->route('cart.index')->with('error', 'Order tidak ditemukan.');
        }

        $order = $orders[$orderId];

        // Buat view resources/views/checkout/success.blade.php
        return view('checkout.success', compact('order'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    // Tampilkan halaman checkout
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong!');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        return view('checkout.index', compact('cart', 'total'));
    }

    // Proses form checkout & buat Snap Token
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

        $user = auth()->user();
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        // Buat Order ID Unik
        $midtransOrderId = 'ORD-' . $user->id . '-' . time() . '-' . rand(100, 999);

        // Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        // Parameter Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => (int) $total,
            ],
            'customer_details' => [
                'first_name' => $request->nama,
                'email' => $user->email,
                'phone' => $request->telepon,
            ],
        ];

        try {
            // Ambil Snap Token
            $snapToken = Snap::getSnapToken($params);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }

        // Simpan setiap item ke database
        foreach ($cart as $id => $details) {
            Order::create([
                'user_id' => $user->id,
                'product_id' => $id, // Asumsi key cart adalah product_id
                'qty' => $details['quantity'],
                'total_harga' => $details['price'] * $details['quantity'],
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
                'status' => 'baru',

                // Field baru
                'midtrans_order_id' => $midtransOrderId,
                'snap_token' => $snapToken,
                'payment_status' => 'pending',
            ]);
        }

        // Kosongkan cart
        session()->forget('cart');

        // Redirect ke halaman sukses dengan membawa midtrans_order_id
        return redirect()->route('checkout.success', ['order' => $midtransOrderId])->with('success', 'Pesanan berhasil dibuat, silakan bayar!');
    }

    // Halaman sukses (Tampilkan Tombol Bayar)
    public function success($midtransOrderId)
    {
        // Ambil orders berdasarkan group ID
        $orders = Order::where('midtrans_order_id', $midtransOrderId)->get();

        if ($orders->isEmpty()) {
            return redirect()->route('products.index')->with('error', 'Order tidak ditemukan.');
        }

        // Ambil data untuk ditampilkan (cukup dari row pertama karena snap_token sama)
        $order = $orders->first();
        $snapToken = $order->snap_token;
        $total = $orders->sum('total_harga');

        return view('checkout.success', compact('orders', 'snapToken', 'total', 'order'));
    }
}

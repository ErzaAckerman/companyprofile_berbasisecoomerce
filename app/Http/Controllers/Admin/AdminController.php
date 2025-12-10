<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Hitung total produk
        $totalProducts = Product::count();

        // Hitung pesanan baru (kalau belum ada tabel orders, akan otomatis 0)
        $newOrders = class_exists(Order::class)
            ? Order::where('status', 'baru')->count()
            : 0;

        // Hitung admin aktif (kalau belum ada kolom role, juga aman)
        $activeAdmins = User::where('role', 'admin')->count() ?? 0;

        return view('admin.dashboard', compact('totalProducts', 'newOrders', 'activeAdmins'));
    }

    public function pesanan()
    {
        $orders = Order::latest()->get();
        return view('admin.pesanan', compact('orders'));
    }
}

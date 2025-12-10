<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Midtrans\Config;
use Midtrans\Notification;

class PaymentCallbackController extends Controller
{
    public function handle(Request $request)
    {
        // Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        try {
            $notif = new Notification();
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to init notification', 'error' => $e->getMessage()], 400);
        }

        $transaction = $notif->transaction_status;
        $type = $notif->payment_type;
        $orderId = $notif->order_id;
        $fraud = $notif->fraud_status;

        // Cari semua order dengan midtrans_order_id ini
        $orders = Order::where('midtrans_order_id', $orderId)->get();

        if ($orders->isEmpty()) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $paymentStatus = 'pending';

        if ($transaction == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $paymentStatus = 'challenge';
                } else {
                    $paymentStatus = 'success';
                }
            }
        } else if ($transaction == 'settlement') {
            $paymentStatus = 'success';
        } else if ($transaction == 'pending') {
            $paymentStatus = 'pending';
        } else if ($transaction == 'deny') {
            $paymentStatus = 'failed';
        } else if ($transaction == 'expire') {
            $paymentStatus = 'expired';
        } else if ($transaction == 'cancel') {
            $paymentStatus = 'cancelled';
        }

        // Update semua order yang terkait
        foreach ($orders as $order) {
            $order->update([
                'payment_status' => $paymentStatus,
                'status' => ($paymentStatus == 'success') ? 'dibayar' : $order->status, // Update status utama jika perlu
            ]);
        }

        return response()->json(['message' => 'Notification processed', 'status' => $paymentStatus]);
    }
}

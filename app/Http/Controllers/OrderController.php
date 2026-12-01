<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        return view('cart.checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'payment_method' => 'required|in:Transfer Bank,E-Wallet,COD',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'order_number' => 'GH-' . strtoupper(Str::random(8)),
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_method' => $request->payment_method,
            'total' => $total,
            'status' => 'Menunggu',
        ]);

        session()->forget('cart');

        return redirect()->route('payment.show', $order->order_number);
    }

    public function payment($order_number)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        return view('cart.payment', compact('order'));
    }

    public function confirmPayment($order_number)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        if ($order->status !== 'Menunggu') {
            return redirect()->route('payment.show', $order->order_number);
        }

        if ($order->payment_method !== 'COD') {
            $order->update([
                'status' => 'Dibayar',
            ]);
        }

        return view('cart.success', compact('order'));
    }
}

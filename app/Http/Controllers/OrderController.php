<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'total' => 'required|integer|min:1',
        ]);

        $order = Order::create([
            'user_id'      => auth()->id(),
            'order_number' => 'NK' . strtoupper(uniqid()),
            'items'        => $request->items,
            'total'        => $request->total,
            'address'      => $request->address,
            'phone'        => $request->phone,
            'notes'        => $request->notes,
            'status'       => 'pending',
        ]);

        return response()->json([
            'success'      => true,
            'order_number' => $order->order_number,
        ]);
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())
                       ->latest()
                       ->get();
        return view('my-orders', compact('orders'));
    }
}
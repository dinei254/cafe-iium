<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Cafeteria;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
   public function index()
{
    $cafeteria = Cafeteria::where('user_id', Auth::user()->id)->first();

    if (!$cafeteria) {
        abort(403);
    }

    $orders = $cafeteria->orders()
        ->where('status', '!=', 'cancelled') // 👈 hide cancelled orders
        ->with(['user', 'items.menuItem'])
        ->latest()
        ->get();

    return view('vendor.orders.index', compact('orders'));
}

    public function updateStatus($orderId)
{
    $order = \App\Models\Order::findOrFail($orderId);

    // Simple status flow
    if ($order->status === 'pending') {
        $order->status = 'preparing';
    } elseif ($order->status === 'preparing') {
        $order->status = 'ready';
    }

    $order->save();

    return redirect()->back();
}

}

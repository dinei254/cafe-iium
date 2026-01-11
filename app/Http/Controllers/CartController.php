<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;


class CartController extends Controller
{
    public function add($id)
    {
        $item = MenuItem::findOrFail($id);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name' => $item->name,
                'price' => $item->price,
                'quantity' => 1,
                'image' => $item->image,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Item added to cart');
    }
    public function index()
{
    $cart = session()->get('cart', []);
    return view('cart.index', compact('cart'));
}


public function checkout()
{
    $cart = session()->get('cart');

    if (!$cart || count($cart) === 0) {
        return redirect()->route('cart.index');
    }

    // For now, assume all items are from ONE cafeteria
    $firstItemId = array_key_first($cart);
    $menuItem = \App\Models\MenuItem::find($firstItemId);
    $cafeteriaId = $menuItem->cafeteria_id;

    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    $order = Order::create([
        'user_id' => Auth::id(),

        'cafeteria_id' => $cafeteriaId,
        'total_price' => $total,
        'status' => 'pending',
    ]);

    foreach ($cart as $id => $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $id,
            'quantity' => $item['quantity'],
            'price' => $item['price'],
        ]);
    }

    session()->forget('cart');

    return redirect()->route('orders')->with('success', 'Order placed successfully');
}
public function remove($id)
{
    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        unset($cart[$id]);
        session()->put('cart', $cart);
    }

    return redirect()->route('cart.index');
}

}

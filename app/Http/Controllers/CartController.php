<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add($id)
    {
        $user = Auth::user();

        $cart = $user->cart ?? Cart::create([
            'user_id' => $user->id
        ]);

        $menu = Menu::findOrFail($id);

        $item = $cart->items()->where('menu_id', $menu->id)->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            $cart->items()->create([
                'menu_id' => $menu->id,
                'quantity' => 1
            ]);
        }

        return redirect()->back()->with('success', 'Item added to cart!');
    }

    public function view()
    {
        $cart = Auth::user()->cart;

        return view('cart', compact('cart'));
    }
}

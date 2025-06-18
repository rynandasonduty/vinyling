<?php
namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Cart;
use App\Models\Vinyl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())->with('items.vinyl')->first();
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Vinyl $vinyl)
    {
        $user = Auth::user();
        $quantity = $request->input('quantity', 1);

        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        $cartItem = $cart->items()->where('vinyl_id', $vinyl->id)->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
        } else {
            $cart->items()->create(['vinyl_id' => $vinyl->id, 'quantity' => $quantity]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Vinyl added to cart!',
                'cart_count' => Cart::where('user_id', Auth::id())->first()?->items()->sum('quantity') ?? 0 // Hitung total item
            ]);
        }

        // Jika tidak, lakukan redirect seperti biasa (fallback)
        return redirect()->route('cart.index')->with('success', 'Vinyl added to cart!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $quantity = $request->input('quantity');
        if ($quantity > 0) {
            $cartItem->update(['quantity' => $quantity]);
        } else {
            $cartItem->delete();
        }
        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();
        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }
}
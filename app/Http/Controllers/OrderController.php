<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Vinyl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        $cart = $user->cart()->with('items.vinyl')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('home')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($user, $cart) {
            $totalAmount = 0;
            foreach ($cart->items as $item) {
                $totalAmount += $item->quantity * $item->vinyl->price;
            }

            $order = $user->orders()->create([
                'order_number' => 'VINYL-' . strtoupper(uniqid()),
                'total_amount' => $totalAmount,
                'status' => 'completed',
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'vinyl_id' => $item->vinyl->id,
                    'title' => $item->vinyl->title,
                    'artist' => $item->vinyl->artist,
                    'quantity' => $item->quantity,
                    'price' => $item->vinyl->price,
                ]);

                $vinyl = Vinyl::find($item->vinyl_id);
                if ($vinyl) {
                     $vinyl->decrement('stockQuantity', $item->quantity);
                }
            }

            $cart->items()->delete();
            return $order;
        });

        return redirect()->route('invoice.show', $order)->with('success', 'Order placed successfully!');
    }

    public function show(Order $order)
    {
        if (Auth::id() !== $order->user_id) {
            abort(403, 'Unauthorized action.');
        }
        return view('invoice.show', compact('order'));
    }
}

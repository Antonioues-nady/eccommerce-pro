<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;
use App\Models\Proudect;
use Illuminate\Support\Facades\Auth;

class AddtoCardController extends Controller
{
public function getCard()
{
    $card = Card::with('proudect')->where('user_id', Auth::id())->get();
    return view('web.card.card', compact('card'));
}


public function remove($id)
{
    $cart = Card::findOrFail($id);
    $cart->delete();

    return back()->with('success', 'Item removed from cart');
}
    public function addToCart(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add to cart',
            ], 401);
        }

        $product_id = $request->product_id;
        $qty = $request->quantity; // Changed from $request->qty to match the AJAX data
        $user_id = Auth::id();

        // Check if product exists and has stock
        $product = Proudect::where('id', $product_id)
            ->where('qty', '>', 0)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found or out of stock',
            ], 404);
        }

        // Check if product is already in cart
        if (Card::where('user_id', $user_id)
            ->where('product_id', $product_id)
            ->exists()
        ) {

            return response()->json([
                'success' => false,
                'message' => 'Product already in cart',
            ], 400);
        }

        // Add to cart
        try {
            Card::create([
                'user_id' => $user_id,
                'product_id' => $product_id,
                'qty' => $qty,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully',
                'cart_count' => Card::where('user_id', $user_id)->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add product to cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

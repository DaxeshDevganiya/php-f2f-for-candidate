<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{
    public function addToCart(Request $request){
         $user = Auth::user();
    
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'status' => 422
            ], 422);
        }

        $productId = $request->product_id;
        $quantity = $request->quantity;
        $product = Product::find($productId);

        if (!$product || $product->stock < $quantity) {
            return response()->json([
                'message' => 'Insufficient stock',
                'status' => 400
            ], 400);
        }

        try {
        
            $cart = Cart::where('user_id', $user->id)->where('status', 'open')->first();
                if (!$cart) {
                    $cart = Cart::create(['user_id' => $user->id, 'status' => 'open', 'total_amount' => 0]);
                }

            
            $cartItem = CartItem::where('cart_id', $cart->id)->where('product_id', $productId)->first();
            if ($cartItem) {
                $cartItem->quantity += $quantity;
                $cartItem->line_total = $cartItem->quantity * $product->price;
                $cartItem->save();
            } else {
                CartItem::create([
                    'cart_id' => $cart->id, 
                    'product_id' => $productId,
                    'user_id' => $user->id,
                    'quantity' => $quantity, 
                    'unit_price' => $product->price,
                    'line_total' => $quantity * $product->price
                ]);
            }

            
            $cart->total_amount = CartItem::where('cart_id', $cart->id)->sum('line_total');
            $cart->save();

        } catch (\Exception $e) {
            return response()->json(['message' => 'Cart update failed', 'status' => 500], 500);
        }

        return response()->json(['message' => 'Added to cart', 'status' => 200]);
    }

}
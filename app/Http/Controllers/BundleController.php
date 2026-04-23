<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BundleController extends Controller
{
    /**
     * Add bundle to cart
     */
    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'network' => 'required|in:mtn,telecel,airtel-bigtime,airtel-ishare',
            'size' => 'required|string',
            'price' => 'required|numeric|min:0',
            'recipient_number' => [
                'required',
                'regex:/^(0[235][0-9]{8})$/',
                function ($attribute, $value, $fail) {
                    // Check if number is not broadband/turbonet
                    $broadbandPrefixes = ['0244', '0245', '0246', '0247'];
                    $prefix = substr($value, 0, 4);
                    if (in_array($prefix, $broadbandPrefixes)) {
                        $fail('Broadband and turbonet SIMs are not supported.');
                    }
                }
            ]
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        // Check user balance
        if ($user->wallet_balance < $request->price) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient wallet balance. Please load your wallet.'
            ], 400);
        }

        try {
            // Check if same item already in cart
            $cartItem = Cart::where('user_id', $user->id)
                ->where('network', $request->network)
                ->where('size', $request->size)
                ->where('recipient_number', $request->recipient_number)
                ->first();

            if ($cartItem) {
                // Update quantity
                $cartItem->increment('quantity');
            } else {
                // Create new cart item
                $cartItem = Cart::create([
                    'user_id' => $user->id,
                    'network' => $request->network,
                    'size' => $request->size,
                    'price' => $request->price,
                    'recipient_number' => $request->recipient_number,
                    'quantity' => 1
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Bundle added to cart successfully',
                'cart_count' => $user->carts()->count(),
                'cart_item' => [
                    'id' => $cartItem->id,
                    'size' => $cartItem->size,
                    'price' => '₵ ' . number_format($cartItem->price, 2),
                    'recipient_number' => $cartItem->recipient_number,
                    'network' => $cartItem->network,
                    'quantity' => $cartItem->quantity
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add to cart: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get cart count
     */
    public function getCartCount()
    {
        $user = Auth::user();
        $count = $user->carts()->count();
        
        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * Get cart items
     */
    public function getCart()
    {
        $user = Auth::user();
        
        $cartItems = $user->carts()->get()->map(function ($cart) {
            return [
                'id' => $cart->id,
                'size' => $cart->size,
                'price' => '₵ ' . number_format($cart->price, 2),
                'raw_price' => $cart->price,
                'recipient_number' => $cart->recipient_number,
                'network' => $cart->network,
                'quantity' => $cart->quantity,
                'total' => '₵ ' . number_format($cart->total, 2)
            ];
        });

        return response()->json([
            'success' => true,
            'cart_items' => $cartItems,
            'cart_count' => $user->carts()->count(),
            'cart_total' => '₵ ' . number_format($user->carts()->get()->sum('total'), 2),
            'raw_cart_total' => $user->carts()->get()->sum('total')
        ]);
    }

    /**
     * Remove from cart
     */
    public function removeFromCart($cartId)
    {
        $user = Auth::user();
        
        $cartItem = $user->carts()->where('id', $cartId)->first();
        
        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found'
            ], 404);
        }

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
            'cart_count' => $user->carts()->count()
        ]);
    }
}
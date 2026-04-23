<?php

// app/Http/Controllers/CartController.php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Add item to cart (or update if exists).
     * Since the migration has a unique constraint on user_id, network, size, recipient_number,
     * this will update quantity if the exact combination exists, or create new.
     * Note: If you want to allow multiple quantities for the same combo, consider removing the unique
     * constraint or adjusting logic.
     */
    public function add(Request $request)
    {
        $request->validate([
            'network' => 'required|string|in:mtn,telecel,airtel-bigtime,airtel-ishare',
            'size' => 'required|string',
            'price' => 'required|numeric|min:0',
            'recipient_number' => 'required|string|regex:/^(0[235][0-9]{8})$/',
        ]);

        $user = Auth::user();

        $cartItem = Cart::updateOrCreate(
            [
                'user_id' => $user->id,
                'network' => $request->network,
                'size' => $request->size,
                'recipient_number' => $request->recipient_number,
            ],
            [
                'price' => $request->price,
            ]
        );

        // If updating existing, increment quantity (assuming unique constraint allows only one row per combo)
        if ($cartItem->wasChanged()) {
            $cartItem->increment('quantity');
        }

        $cartCount = Cart::where('user_id', $user->id)->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Bundle added to cart successfully!',
            'cart_count' => $cartCount,
            'item' => $cartItem,
        ]);
    }

    /**
     * Get cart item count for the authenticated user.
     */
    public function count()
    {
        $user = Auth::user();
        $count = Cart::where('user_id', $user->id)->sum('quantity');

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }

    /**
     * Get cart items for the user (for /cart page).
     */
    public function index()
    {
        $user = Auth::user();
        $cartItems = Cart::where('user_id', $user->id)->get();

        return response()->json($cartItems); // Or return view if needed
    }

    /**
     * Remove item from cart.
     */
    public function remove(Request $request, $id)
    {
        $user = Auth::user();
        $cartItem = Cart::where('user_id', $user->id)->findOrFail($id);

        $cartItem->delete();

        $cartCount = Cart::where('user_id', $user->id)->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart.',
            'cart_count' => $cartCount,
        ]);
    }
}
<?php

// app/Http/Controllers/OrderController.php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Create a direct order from bundle purchase (e.g., single item buy).
     * Assumes User model has a 'balance' column for wallet deduction.
     * Also adds/updates the item in cart for tracking (as per request to "update cart").
     */
    public function store(Request $request)
    {
        $request->validate([
            'network' => 'required|string|in:mtn,telecel,airtel,airteltigo',
            'size' => 'required|string',
            'volume' => 'required|string',
            'price' => 'required|numeric|min:0',
            'recipient_number' => 'required|string|regex:/^(0[235][0-9]{8})$/',
        ]);

        $user = Auth::user();
        $total = $request->price;

        // Check balance (assuming User has 'balance' attribute/column)
        if ($user->balance < $total) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient wallet balance. Please load your wallet.',
            ], 400);
        }

        // Deduct from balance
        $user->decrement('balance', $total);

        // Generate transaction ID
        $transactionId = 'GD-' . Str::upper(Str::random(8)) . '-' . now()->format('Ymd');

        // New Map your network names to Hubnet's expected format
            $networkMapping = [
                'mtn' => 'mtn',
                'telecel' => 'at', // Telecel maps to 'at' according to API docs
                'airtel' => 'airtel', // Airtel maps to 'airtel'
            ];

        $hubnetNetwork = $networkMapping[$request->network] ?? 'mtn';

        // Prepare API request data
        $referrer = "0540210522"; // Using recipient as referrer for simplicity; adjust as needed
    $apiData = [
        'phone' => $request->recipient_number,
        'volume' => $request->volume,
        'reference' => $transactionId,
        'referrer' => $referrer, // Using recipient as referrer
        'webhook' => config('services.hubnet.webhook', 'https://3datagh.com/webhook/hubnet')
    ];

    // Make API call to Hubnet
    $apiResponse = $this->sendToHubnet($hubnetNetwork, $apiData);

    // Determine order status based on API response
    $orderStatus = 'pending';
    $apiError = null;

// Determine order status based on API response
// We removed the balance increment (refund) here
if ($apiResponse && ($apiResponse['status'] ?? false) && ($apiResponse['code'] ?? '') === '0000') {
    $orderStatus = 'processing'; 
    $apiError = null;
} else {
    // API failed, but we keep the money. 
    // We set status to 'failed' or 'failed_api' for manual retry.
    $orderStatus = 'failed'; 
    $apiError = $apiResponse['reason'] ?? $apiResponse['message'] ?? 'API request failed';
}






        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'network' => $request->network,
            'size' => $request->size,
            'price' => $total,
            'volume' => $request->volume,
            'recipient_number' => $request->recipient_number,
            'status' => 'processing', // Set to 'processing' immediately; can be updated to 'completed' or 'failed' based on webhook later
            'transaction_id' => $transactionId,
            'notes' => 'Direct bundle purchase',
        ]);

        // Also update/add to cart (as per request; this allows cart to reflect purchased/pending items)
        Cart::updateOrCreate(
            [
                'user_id' => $user->id,
                'network' => $request->network,
                'size' => $request->size,
                'recipient_number' => $request->recipient_number,
            ],
            [
                'price' => $total,
                'quantity' => 1,
            ]
        );

        // Emit event or update cart count in UI via JS
        $cartCount = Cart::where('user_id', $user->id)->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Order created successfully! Transaction ID: ' . $transactionId,
            'order' => $order,
            'cart_count' => $cartCount,
            'new_balance' => $user->balance,
        ]);
    }

    /**
     * Checkout all cart items to orders (batch create orders from cart).
     * Processes all cart items as separate orders, deducts total balance, clears cart.
     */
    public function checkout(Request $request)
    {
        $user = Auth::user();
        $cartItems = Cart::where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty.',
            ], 400);
        }

        $totalAmount = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        if ($user->balance < $totalAmount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient wallet balance for checkout.',
            ], 400);
        }

        // Deduct total from balance
        $user->decrement('balance', $totalAmount);

        // Create orders for each unique cart item (considering quantity)
        $orders = [];
        foreach ($cartItems as $item) {
            for ($i = 0; $i < $item->quantity; $i++) {
                $transactionId = 'GD-' . Str::upper(Str::random(8)) . '-' . now()->format('Ymd') . '-' . $i;
                $order = Order::create([
                    'user_id' => $user->id,
                    'network' => $item->network,
                    'size' => $item->size,
                    'price' => $item->price,
                    'recipient_number' => $item->recipient_number,
                    'status' => 'pending',
                    'transaction_id' => $transactionId,
                    'notes' => 'Batch checkout from cart',
                ]);
                $orders[] = $order;
            }
        }

        // Clear cart after successful checkout
        Cart::where('user_id', $user->id)->delete();

/*
        return response()->json([
            'success' => true,
            'message' => 'Checkout successful! Created ' . count($orders) . ' order(s).',
            'orders' => $orders,
            'total_amount' => $totalAmount,
            'new_balance' => $user->balance,
            'cart_count' => 0,
        ]);
    }

    */
        return response()->json([
        'success' => $apiResponse['status'] ?? false,
        'message' => $apiResponse['status'] ?? false 
            ? 'Order created successfully and sent to provider! Transaction ID: ' . $transactionId
            : 'Order created but API failed: ' . $apiError,
        'order' => $order,
        'cart_count' => $cartCount,
        'new_balance' => $user->balance,
        'api_response' => $apiResponse, // Optional: for debugging
    ]);
    }



    private function sendToHubnet($network, $data)
{
    $apiUrl = "https://console.hubnet.app/live/api/context/business/transaction/{$network}-new-transaction";
    
    try {
        $client = new \GuzzleHttp\Client();
        
        $response = $client->post($apiUrl, [
            'headers' => [
                'token' => 'Bearer ' . config('services.hubnet.api_key'),
                'Content-Type' => 'application/json',
            ],
            'json' => $data,
            'timeout' => 30,
        ]);
        
        $responseBody = json_decode($response->getBody(), true);
        
        \Log::info('Hubnet API Response', [
            'network' => $network,
            'reference' => $data['reference'],
            'response' => $responseBody
        ]);
        
        return $responseBody;
        
    } catch (\Exception $e) {
        \Log::error('Hubnet API Error', [
            'network' => $network,
            'reference' => $data['reference'],
            'error' => $e->getMessage()
        ]);
        
        return [
            'status' => false,
            'reason' => $e->getMessage(),
            'code' => 'API_ERROR'
        ];
    }
}

    /**
     * Get user's orders (for /history page).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Start with user's orders
        $query = Order::where('user_id', $user->id)
                     ->orderBy('created_at', 'desc');
        
        // Apply date filter
        if ($request->has('date_filter') && $request->date_filter !== 'all') {
            $query = $this->applyDateFilter($query, $request->date_filter);
        }
        
        // Apply status filter
        if ($request->has('status_filter') && $request->status_filter !== 'all') {
            $query->where('status', $request->status_filter);
        }
        
        // Apply search
        if ($request->has('search')) {
            $query->search($request->search);
        }
        
        // Get paginated results
        $orders = $query->paginate(15)->withQueryString();
        
        // Get filter counts for UI
        $filterCounts = $this->getFilterCounts($user->id);
        
        return view('user.orders', compact('orders', 'filterCounts'));
    }
    
    private function applyDateFilter($query, $filter)
    {
        switch ($filter) {
            case 'today':
                return $query->today();
            case 'yesterday':
                return $query->yesterday();
            case 'this_week':
                return $query->thisWeek();
            case 'this_month':
                return $query->thisMonth();
            case 'last_month':
                return $query->lastMonth();
            default:
                return $query;
        }
    }
    
    private function getFilterCounts($userId)
    {
        return [
            'all' => Order::where('user_id', $userId)->count(),
            'today' => Order::where('user_id', $userId)->today()->count(),
            'yesterday' => Order::where('user_id', $userId)->yesterday()->count(),
            'this_week' => Order::where('user_id', $userId)->thisWeek()->count(),
            'this_month' => Order::where('user_id', $userId)->thisMonth()->count(),
            'last_month' => Order::where('user_id', $userId)->lastMonth()->count(),
            'pending' => Order::where('user_id', $userId)->where('status', 'pending')->count(),
            'processing' => Order::where('user_id', $userId)->where('status', 'processing')->count(),
            'completed' => Order::where('user_id', $userId)->where('status', 'completed')->count(),
            'failed' => Order::where('user_id', $userId)->where('status', 'failed')->count(),
        ];
    }
}
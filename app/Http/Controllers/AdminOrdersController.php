<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class AdminOrdersController extends Controller
{

   


    public function orders(Request $request)
    {
 // Base query with user join
    $query = DB::table('orders')
        ->leftJoin('users', 'orders.user_id', '=', 'users.id')
        ->select(
            'orders.*',
            'users.name as customer_name',
            'users.email as customer_email'
        );
    
    // Search by customer name or email
    if ($request->has('search_customer') && $request->search_customer) {
        $searchTerm = $request->search_customer;
        $query->where(function($q) use ($searchTerm) {
            $q->where('users.name', 'LIKE', "%{$searchTerm}%")
              ->orWhere('users.email', 'LIKE', "%{$searchTerm}%");
        });
    }
    
    // Search by transaction ID
    if ($request->has('search_transaction') && $request->search_transaction) {
        $query->where('orders.transaction_id', 'LIKE', "%{$request->search_transaction}%");
    }
    
    // Filter by network
    if ($request->has('network') && $request->network) {
        $query->where('orders.network', $request->network);
    }
    
    // Filter by status
    if ($request->has('status') && $request->status) {
        $query->where('orders.status', $request->status);
    }
    
    // Filter by date range
    if ($request->has('from_date') && $request->from_date) {
        $query->whereDate('orders.created_at', '>=', $request->from_date);
    }
    
    if ($request->has('to_date') && $request->to_date) {
        $query->whereDate('orders.created_at', '<=', $request->to_date);
    }
    
    // Sorting
    $sort = $request->get('sort', 'latest');
    switch ($sort) {
        case 'oldest':
            $query->orderBy('orders.created_at', 'asc');
            break;
        case 'price_high':
            $query->orderBy('orders.price', 'desc');
            break;
        case 'price_low':
            $query->orderBy('orders.price', 'asc');
            break;
        default:
            $query->orderBy('orders.created_at', 'desc');
    }
    
    // Get statistics
    $totalOrders = DB::table('orders')->count();
    $pendingOrders = DB::table('orders')->where('status', 'pending')->count();
    $completedOrders = DB::table('orders')->where('status', 'completed')->count();
    $totalRevenue = DB::table('orders')->where('status', 'completed')->sum('price') ?? 0;
    
    // Get users for dropdown in create modal
    $users = DB::table('users')->select('id', 'name', 'email')->get();
    
    // Paginate results (15 per page)
    $orders = $query->paginate(15)->withQueryString();
    
    // Pass all variables to the view
    return view('admin.orders.index', [
        'orders' => $orders,
        'totalOrders' => $totalOrders,
        'pendingOrders' => $pendingOrders,
        'completedOrders' => $completedOrders,
        'totalRevenue' => $totalRevenue,
        'users' => $users
    ]);
}


public function show($id)
{
    $order = DB::table('orders')
        ->leftJoin('users', 'orders.user_id', '=', 'users.id')
        ->select('orders.*', 'users.name as customer_name', 'users.email as customer_email')
        ->where('orders.id', $id)
        ->first();
    
    if (!$order) {
        abort(404);
    }
    
    return view('admin.orders.show', 
    [
        'order' => $order,
        'users'    => collect(),
    ]);
}

public function edit($id)
{
    $order = DB::table('orders')
        ->leftJoin('users', 'orders.user_id', '=', 'users.id')
        ->select('orders.*', 'users.name as customer_name', 'users.email as customer_email')
        ->where('orders.id', $id)
        ->first();
    
    if (!$order) {
        return response()->json([
            'success' => false,
            'message' => 'Order not found'
        ], 404);
    }
    
    // Get users for dropdown
    $users = DB::table('users')->select('id', 'name', 'email')->get();
    
    return response()->json([
        'success' => true,
        'order' => $order,
        'users' => $users
    ]);
}

public function update(Request $request, $id)
{
    $validated = $request->validate([
        'user_id' => 'nullable|exists:users,id',
        'network' => 'required|string',
        'size' => 'required|string',
        'price' => 'required|numeric|min:0',
        'recipient_number' => 'required|string',
        'status' => 'required|in:pending,processing,completed,failed,cancelled',
        'transaction_id' => 'nullable|string',
        'notes' => 'nullable|string',
        'completed_at' => 'nullable|date'
    ]);
    
    // Auto-set completed_at if status is changed to completed
    if ($validated['status'] == 'completed' && !isset($validated['completed_at'])) {
        $validated['completed_at'] = now();
    }
    
    DB::table('orders')
        ->where('id', $id)
        ->update($validated);
    
    return redirect()->route('admin.orders.index')
        ->with('success', 'Order updated successfully!');
}

public function destroy($id)
{
    DB::table('orders')->where('id', $id)->delete();
    
    return redirect()->route('admin.orders.index')
        ->with('success', 'Order deleted successfully!');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'nullable|exists:users,id',
        'network' => 'required|string',
        'volume' => 'required',
        'size' => 'required|string',
        'price' => 'required|numeric|min:0',
        'recipient_number' => 'required|string',
        'status' => 'required|in:pending,processing,completed,failed',
        'transaction_id' => 'nullable|string',
        'notes' => 'nullable|string'
    ]);
    
    // Auto-generate transaction ID if not provided
    if (empty($validated['transaction_id'])) {
        $validated['transaction_id'] = 'TXN-' . strtoupper(Str::random(10));
    }
    
    // Set completed_at if status is completed
    if ($validated['status'] == 'completed') {
        $validated['completed_at'] = now();
    }
    
    DB::table('orders')->insert($validated);
    
    return redirect()->route('admin.orders.index')
        ->with('success', 'Order created successfully!');
}

public function bulkUpdate(Request $request)
{
    $request->validate([
        'order_ids'   => 'required|array|min:1',
        'order_ids.*' => 'integer|exists:orders,id',
        'status'      => 'required|in:pending,processing,completed,failed,cancelled',
    ]);

    $data = ['status' => $request->status];

    if ($request->status === 'completed') {
        $data['completed_at'] = now();
    }

    DB::table('orders')
        ->whereIn('id', $request->order_ids)
        ->update($data);

    $count = count($request->order_ids);

    return redirect()->route('admin.orders.index')
        ->with('success', "{$count} order(s) updated to \"{$request->status}\" successfully.");
}

}
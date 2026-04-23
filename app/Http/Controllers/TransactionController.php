<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
   public function transactions(Request $request)
{
    // Base query with user info
    $query = DB::table('transactions')
        ->join('users', 'transactions.user_id', '=', 'users.id')
        ->select(
            'transactions.*',
            'users.id as user_id',
            'users.name as user_name',
            'users.email as user_email',
            'users.phone as user_phone',
            'users.balance as user_balance'
        );
    
    // Filter by specific user
    if ($request->filled('user_id')) {
        $query->where('users.id', $request->user_id);
    }
    
    // Filter by user search (name, email, phone)
    if ($request->filled('user_search')) {
        $search = $request->user_search;
        $query->where(function($q) use ($search) {
            $q->where('users.name', 'like', "%{$search}%")
              ->orWhere('users.email', 'like', "%{$search}%")
              ->orWhere('users.phone', 'like', "%{$search}%");
        });
    }
    
    // Filter by transaction type
    if ($request->filled('type')) {
        $query->where('transactions.type', $request->type);
    }
    
    // Filter by status
    if ($request->filled('status')) {
        $query->where('transactions.status', $request->status);
    }
    
    // Filter by payment method
    if ($request->filled('payment_method')) {
        $query->where('transactions.payment_method', $request->payment_method);
    }
    
    // Filter by date range
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('transactions.created_at', [
            Carbon::parse($request->start_date)->startOfDay(),
            Carbon::parse($request->end_date)->endOfDay()
        ]);
    }
    
    // Get user list for dropdown
    $users = DB::table('users')
        ->select('id', 'name', 'email', 'phone')
        ->orderBy('name')
        ->get();
    
    // Get total users count for stats
    $totalUsers = DB::table('users')->count();
    
    // Get active users with transactions (last 30 days)
    $activeUsers = DB::table('transactions')
        ->join('users', 'transactions.user_id', '=', 'users.id')
        ->where('transactions.created_at', '>=', Carbon::now()->subDays(30))
        ->distinct('users.id')
        ->count('users.id');
    
    // Get top users by transaction count
    $topUsers = DB::table('transactions')
        ->join('users', 'transactions.user_id', '=', 'users.id')
        ->select(
            'users.id',
            'users.name',
            'users.email',
            DB::raw('COUNT(transactions.id) as transaction_count'),
            DB::raw('SUM(CASE WHEN transactions.status = "success" THEN transactions.amount ELSE 0 END) as total_amount')
        )
        ->groupBy('users.id', 'users.name', 'users.email')
        ->orderBy('transaction_count', 'desc')
        ->limit(5)
        ->get();
    
    // Get user transaction statistics
    $userStats = DB::table('users')
        ->leftJoin('transactions', 'users.id', '=', 'transactions.user_id')
        ->select(
            'users.id',
            'users.name',
            'users.email',
            DB::raw('COUNT(transactions.id) as total_transactions'),
            DB::raw('SUM(CASE WHEN transactions.status = "success" THEN transactions.amount ELSE 0 END) as total_spent'),
            DB::raw('MAX(transactions.created_at) as last_transaction')
        )
        ->groupBy('users.id', 'users.name', 'users.email')
        ->orderBy('total_transactions', 'desc')
        ->get();
    
    // Get all transactions with pagination
    $allTransactions = $query->orderBy('transactions.created_at', 'desc')
        ->paginate(50)
        ->withQueryString();
    
    // Calculate summary for current filter
    $summary = DB::table('transactions')
        ->when($request->filled('user_id'), function($q) use ($request) {
            $q->where('user_id', $request->user_id);
        })
        ->when($request->filled('user_search'), function($q) use ($request) {
            $q->join('users', 'transactions.user_id', '=', 'users.id')
              ->where(function($query) use ($request) {
                  $query->where('users.name', 'like', "%{$request->user_search}%")
                        ->orWhere('users.email', 'like', "%{$request->user_search}%")
                        ->orWhere('users.phone', 'like', "%{$request->user_search}%");
              });
        })
        ->select(
            DB::raw('COUNT(*) as total_count'),
            DB::raw('SUM(CASE WHEN status = "success" THEN amount ELSE 0 END) as total_amount'),
            DB::raw('COUNT(CASE WHEN status = "success" THEN 1 END) as successful_count'),
            DB::raw('COUNT(CASE WHEN status = "pending" THEN 1 END) as pending_count'),
            DB::raw('COUNT(CASE WHEN status = "failed" THEN 1 END) as failed_count')
        )
        ->first();
    
    return view('admin.transactions', [
        'allTransactions' => $allTransactions,
        'users' => $users,
        'totalUsers' => $totalUsers,
        'activeUsers' => $activeUsers,
        'topUsers' => $topUsers,
        'userStats' => $userStats,
        'summary' => $summary
    ]);
}
}
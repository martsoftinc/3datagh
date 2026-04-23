<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
{
    $todayStart = Carbon::today()->startOfDay();
    $todayEnd = Carbon::today()->endOfDay();
    
    $yesterdayStart = Carbon::yesterday()->startOfDay();
    $yesterdayEnd = Carbon::yesterday()->endOfDay();
    
    $ordersCount = [
        'today' => DB::table('orders')
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->count(),
        
        'pending' => DB::table('orders')
            ->where('status', 'pending')
            ->count(),
        
        'this_month' => DB::table('orders')
            ->whereBetween('created_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth()
            ])->count(),
        
        'last_month' => DB::table('orders')
            ->whereBetween('created_at', [
                Carbon::now()->subMonth()->startOfMonth(),
                Carbon::now()->subMonth()->endOfMonth()
            ])->count(),
        
        'total' => DB::table('orders')->count(),
    ];
    
    // Calculate Revenue Statistics
    $revenueStats = [
        'today' => DB::table('orders')
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->sum('price'),
        
        'yesterday' => DB::table('orders')
            ->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])
            ->sum('price'),
        
        'this_month' => DB::table('orders')
            ->whereBetween('created_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth()
            ])->sum('price'),
        
        'last_month' => DB::table('orders')
            ->whereBetween('created_at', [
                Carbon::now()->subMonth()->startOfMonth(),
                Carbon::now()->subMonth()->endOfMonth()
            ])->sum('price'),
        
        'this_year' => DB::table('orders')
            ->whereBetween('created_at', [
                Carbon::now()->startOfYear(),
                Carbon::now()->endOfYear()
            ])->sum('price'),
        
        'total_revenue' => DB::table('orders')->sum('price'),
    ];
    
    // Calculate percentage change vs yesterday
    $revenueStats['vs_yesterday_percentage'] = $revenueStats['yesterday'] > 0 
        ? (($revenueStats['today'] - $revenueStats['yesterday']) / $revenueStats['yesterday']) * 100 
        : ($revenueStats['today'] > 0 ? 100 : 0);
    
    // Calculate percentage change vs last month
    $revenueStats['vs_last_month_percentage'] = $revenueStats['last_month'] > 0 
        ? (($revenueStats['this_month'] - $revenueStats['last_month']) / $revenueStats['last_month']) * 100 
        : ($revenueStats['this_month'] > 0 ? 100 : 0);
    
    // Fetch total wallet balance from users table
    $totalWalletBalance = DB::table('users')->sum('balance');
    
    // Optional: Get additional wallet statistics
    $walletStats = [
        'total_balance' => $totalWalletBalance,
        'average_balance' => DB::table('users')->avg('balance'),
        'users_with_balance' => DB::table('users')->where('balance', '>', 0)->count(),
        'max_balance' => DB::table('users')->max('balance'),
    ];
    
    // Fetch recent orders with LEFT JOIN to users table
    $recentOrders = DB::table('orders')
        ->leftJoin('users', 'orders.user_id', '=', 'users.id')
        ->select(
            'orders.id',
            'orders.transaction_id',
            'orders.network',
            'orders.size',
            'orders.price',
            'orders.status',
            'orders.recipient_number as phone',
            'orders.created_at',
            'users.name as customer_name',
            'users.email as customer_email',
            'users.phone as customer_phone',
            'users.balance as user_balance'
        )
        ->orderBy('orders.created_at', 'desc')
        ->limit(20)
        ->get();
    
    return view('admin.home', [
        'users' => collect(),
        'ordersCount' => $ordersCount,
        'recentOrders' => $recentOrders,
        'totalWalletBalance' => $totalWalletBalance,
        'walletStats' => $walletStats,
        'revenueStats' => $revenueStats,
    ]);
}
}

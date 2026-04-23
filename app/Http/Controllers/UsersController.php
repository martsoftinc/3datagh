<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TopupClaim;
use Illuminate\Support\Str;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UsersController extends Controller
{
    public function dashboard()
   {
        $user = auth()->user();
        
        // 1. Total amount spent today (only completed orders)
        $todayAmount = $user->orders()
            ->today()
            #->where('status', 'completed')
            ->sum('price');
        
        // 2. Total internet bundles ordered today 
        // (This is the SAME as total orders today - these are identical)
        $todayBundles = $user->orders()
            ->today()
            ->count();
        
        // 3. Total orders today - This is the SAME as $todayBundles
        // Both represent the count of orders placed today
        $totalOrdersToday = $todayBundles; // Same value!
        
        return view('user.dashboard', [
            'todayAmount' => (float) $todayAmount,
            'todayBundles' => $todayBundles,
            'totalOrdersToday' => $totalOrdersToday,
        ]);
    }

    public function showClaimForm()
{
    // Get recent claims for the current user
    $recentClaims = TopupClaim::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
    
    return view('user.claimtopup', compact('recentClaims'));
}

public function processClaim(Request $request)
{
    $request->validate([
        'transaction_id' => 'required|string|min:6|max:50',
        
    ]);

    $topupClaim = \App\Models\TopupClaim::create([
        'user_id' => auth()->id(),
        'transaction_id' => $request->transaction_id,
        'status' => 'pending',
    ]);
    
    
    
    return back()->with('success', 'Top-up claimed successfully! Funds will be added to your wallet shortly.');
}

 public function index(Request $request)
    {
        // Get all users with role 'user' by default
        $query = User::where('role', 'user');
        
        // Apply search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        // Apply additional filters
        switch ($request->get('filter')) {
            case 'with_balance':
                $query->where('balance', '>', 0);
                break;
            case 'no_balance':
                $query->where('balance', 0);
                break;
            case 'admins':
                $query->where('role', 'admin');
                break;
            case 'all':
                // Remove role filter to show all users
                $query = User::query();
                break;
        }
        
        // Get statistics
        $totalUsers = User::count();
        $thisMonthUsers = User::whereMonth('created_at', Carbon::now()->month)
                              ->whereYear('created_at', Carbon::now()->year)
                              ->count();
        $lastMonthUsers = User::whereMonth('created_at', Carbon::now()->subMonth()->month)
                              ->whereYear('created_at', Carbon::now()->subMonth()->year)
                              ->count();
        
        // Calculate growth percentage
        $userGrowthPercentage = $lastMonthUsers > 0 
            ? round((($thisMonthUsers - $lastMonthUsers) / $lastMonthUsers) * 100, 1)
            : 0;
            
        // Order and paginate
        $users = $query->orderBy('created_at', 'desc')
                       ->paginate(10)
                       ->withQueryString();

        return view('admin.users', compact(
            'users',
            'totalUsers',
            'thisMonthUsers',
            'lastMonthUsers',
            'userGrowthPercentage'
        ));
    }

    public function loadWallet(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'amount' => 'required|numeric|min:0.01|max:10000',
        'payment_method' => 'required|string|in:cash,mobile_money,bank_transfer,admin_deposit,other',
        'description' => 'nullable|string|max:255'
    ]);

    try {
        DB::beginTransaction();

        $user = User::findOrFail($request->user_id);
        $amount = $request->amount;
        $previousBalance = $user->balance;

        // Update user balance
        $user->balance += $amount;
        $user->save();

        // Create transaction record - USING CORRECT VALUES FOR YOUR SCHEMA
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'amount' => $amount,
            'reference' => 'ADMIN_' . now()->format('YmdHis') . '_' . Str::random(6),
            'type' => 'credit', // Must be 'credit' or 'debit' (use 'credit' for adding funds)
            'status' => 'completed', // Must be 'pending', 'completed', or 'failed'
            'payment_method' => $request->payment_method,
            'metadata' => json_encode([
                'admin_id' => auth()->id(),
                'description' => $request->description,
                'previous_balance' => $previousBalance,
                'new_balance' => $user->balance,
                'admin_note' => 'Admin wallet load',
                'transaction_type' => 'wallet_load',
                'loaded_by_admin' => true,
                'admin_name' => auth()->user()->name
            ])
        ]);

        // Log the activity
        /*
        activity()
            ->causedBy(auth()->user())
            ->performedOn($user)
            ->withProperties([
                'amount' => $amount,
                'previous_balance' => $previousBalance,
                'new_balance' => $user->balance,
                'transaction_id' => $transaction->id,
                'reference' => $transaction->reference
            ])
            ->log('Admin loaded wallet balance'); */

        DB::commit(); 
        return response()->json([
            'success' => true,
            'message' => 'Wallet loaded successfully!',
            'new_balance' => $user->balance,
            'transaction_id' => $transaction->id,
            'reference' => $transaction->reference
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        
        \Log::error('Failed to load wallet', [
            'user_id' => $request->user_id,
            'amount' => $amount ?? null,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to load wallet: ' . $e->getMessage()
        ], 500);
    }
}
    
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }
    
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'balance' => 'required|numeric|min:0',
            'role' => 'required|in:user,admin',
            'password' => 'nullable|min:8',
        ]);
        
        $data = $request->only(['name', 'email', 'phone', 'balance', 'role']);
        
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }
        
        if ($request->email_verified_at === 'now') {
            $data['email_verified_at'] = Carbon::now();
        } elseif (empty($request->email_verified_at)) {
            $data['email_verified_at'] = null;
        }
        
        $user->update($data);
        
        return redirect()->back()->with('success', 'User updated successfully!');
    }
    
    public function destroy(User $user)
    {
        // Prevent deleting own account
        if ($user->id === auth()->id()) {
            return response()->json(['error' => 'You cannot delete your own account'], 403);
        }
        
        $user->delete();
        return response()->json(['success' => true]);
    }
    
    public function export(Request $request)
    {
        // Export logic here (CSV, Excel, PDF)
        // You can use Laravel Excel package for this
        
        return response()->download($exportFile);
    }
}

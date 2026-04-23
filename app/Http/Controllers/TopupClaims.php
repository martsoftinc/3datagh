<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TopupClaims extends Controller
{
    public function topupClaims(Request $request)
{
    // Base query with user info
    $query = DB::table('topup_claims')
        ->join('users', 'topup_claims.user_id', '=', 'users.id')
        ->select(
            'topup_claims.*',
            'users.name as user_name',
            'users.email as user_email',
            'users.phone as user_phone'
        );
    
    // Filter by status
    if ($request->filled('status')) {
        $query->where('topup_claims.status', $request->status);
    }
    
    // Filter by user search
    if ($request->filled('user_search')) {
        $search = $request->user_search;
        $query->where(function($q) use ($search) {
            $q->where('users.name', 'like', "%{$search}%")
              ->orWhere('users.email', 'like', "%{$search}%")
              ->orWhere('users.phone', 'like', "%{$search}%");
        });
    }
    
    // Filter by transaction ID
    if ($request->filled('transaction_id')) {
        $query->where('topup_claims.transaction_id', 'like', "%{$request->transaction_id}%");
    }
    
    // Filter by date range
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('topup_claims.created_at', [
            Carbon::parse($request->start_date)->startOfDay(),
            Carbon::parse($request->end_date)->endOfDay()
        ]);
    }
    
    // Get user list for dropdown
    $users = DB::table('users')
        ->select('id', 'name', 'email', 'phone')
        ->orderBy('name')
        ->get();
    
    // Get statistics
    $totalClaims = DB::table('topup_claims')->count();
    $pendingClaims = DB::table('topup_claims')->where('status', 'pending')->count();
    $completedClaims = DB::table('topup_claims')->where('status', 'completed')->count();
    $cancelledClaims = DB::table('topup_claims')->where('status', 'cancelled')->count();
    
    // Get today's claims
    $todayClaims = DB::table('topup_claims')
        ->whereDate('created_at', Carbon::today())
        ->count();
    
    // Get recent claims (last 7 days)
    $weekClaims = DB::table('topup_claims')
        ->where('created_at', '>=', Carbon::now()->subDays(7))
        ->count();
    
    // Get all claims with pagination
    $allClaims = $query->orderBy('topup_claims.created_at', 'desc')
        ->paginate(50)
        ->withQueryString();
    
    return view('admin.topup-claims', [
        'allClaims' => $allClaims,
        'users' => $users,
        'totalClaims' => $totalClaims,
        'pendingClaims' => $pendingClaims,
        'completedClaims' => $completedClaims,
        'cancelledClaims' => $cancelledClaims,
        'todayClaims' => $todayClaims,
        'weekClaims' => $weekClaims
    ]);
}

// Update status method
public function updateTopupStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,completed,cancelled'
    ]);
    
    $updated = DB::table('topup_claims')
        ->where('id', $id)
        ->update([
            'status' => $request->status,
            'updated_at' => now()
        ]);
    
    if ($updated) {
        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully'
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => 'Failed to update status'
    ], 400);
}


public function getClaimDetails($id)
{
    $claim = DB::table('topup_claims')
        ->join('users', 'topup_claims.user_id', '=', 'users.id')
        ->select(
            'topup_claims.*',
            'users.name as user_name',
            'users.email as user_email',
            'users.phone as user_phone'
        )
        ->where('topup_claims.id', $id)
        ->first();
    
    if (!$claim) {
        return response()->json([
            'success' => false,
            'message' => 'Claim not found'
        ], 404);
    }
    
    return response()->json([
        'success' => true,
        'claim' => $claim
    ]);
}
}

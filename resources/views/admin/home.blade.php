@extends('admin.layout')

@section('title', 'Dashboard')
@php
use Carbon\Carbon;
@endphp
@section('content')
    <!-- Create Manual Order Button -->
    <div class="mb-8">
         <!-- <button id="createOrderBtn" class="bg-primary hover:bg-secondary text-white font-semibold py-3 px-6 rounded-lg shadow-md transition flex items-center">
            <i class="fas fa-plus-circle mr-2"></i>
            Create Manual Order
        </button>-->
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-10">
        <!-- Today's Orders -->

        <!-- Add this as a fifth card or replace one of the existing cards -->
<div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-indigo-500">
    <div class="flex justify-between items-start">
        <div>
            <p class="text-gray-500 text-sm">Total Wallet Balance</p>
            <p class="text-3xl font-bold text-gray-800 mt-2">GHS {{ number_format($totalWalletBalance ?? 0, 2) }}</p>
        </div>
        <div class="bg-indigo-100 p-3 rounded-lg">
            <i class="fas fa-wallet text-indigo-600 text-xl"></i>
        </div>
    </div>
</div>

        <div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Today's Orders</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $ordersCount['today'] }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-yellow-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Pending Orders</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $ordersCount['pending'] ?? 0 }}</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- This Month Orders -->
        <div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-green-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">This Month Orders</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $ordersCount['this_month'] ?? 0 }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-calendar-alt text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Last Month Orders -->
        <div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-purple-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm">Last Month Orders</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $ordersCount['last_month'] ?? 0 }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-lg">
                    <i class="fas fa-chart-bar text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- revenue card -->


        <!-- Revenue Stats Row -->

    <!-- Today's Revenue -->
    <div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-emerald-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm">Today's Revenue</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">GHS {{ number_format($revenueStats['today'] ?? 0, 2) }}</p>
                @if(isset($revenueStats['vs_yesterday_percentage']))
                    <p class="text-xs mt-1 {{ $revenueStats['vs_yesterday_percentage'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        <i class="fas {{ $revenueStats['vs_yesterday_percentage'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                        {{ abs($revenueStats['vs_yesterday_percentage']) }}% vs yesterday
                    </p>
                @endif
            </div>
            <div class="bg-emerald-100 p-3 rounded-lg">
                <i class="fas fa-dollar-sign text-emerald-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Yesterday's Revenue -->
    <div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-teal-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm">Yesterday's Revenue</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">GHS {{ number_format($revenueStats['yesterday'] ?? 0, 2) }}</p>
            </div>
            <div class="bg-teal-100 p-3 rounded-lg">
                <i class="fas fa-calendar-day text-teal-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- This Month Revenue -->
    <div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm">This Month Revenue</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">GHS {{ number_format($revenueStats['this_month'] ?? 0, 2) }}</p>
                @if(isset($revenueStats['vs_last_month_percentage']))
                    <p class="text-xs mt-1 {{ $revenueStats['vs_last_month_percentage'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        <i class="fas {{ $revenueStats['vs_last_month_percentage'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                        {{ abs($revenueStats['vs_last_month_percentage']) }}% vs last month
                    </p>
                @endif
            </div>
            <div class="bg-blue-100 p-3 rounded-lg">
                <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Last Month Revenue -->
    <div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-purple-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm">Last Month Revenue</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">GHS {{ number_format($revenueStats['last_month'] ?? 0, 2) }}</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-lg">
                <i class="fas fa-chart-line text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>


<!-- Second Row for Additional Revenue Stats -->
    <!-- This Year Revenue -->
    <div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-amber-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm">This Year Revenue</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">GHS {{ number_format($revenueStats['this_year'] ?? 0, 2) }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ Carbon::now()->format('Y') }}</p>
            </div>
            <div class="bg-amber-100 p-3 rounded-lg">
                <i class="fas fa-calendar-year text-amber-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Revenue 
    <div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-rose-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm">Total Revenue (All Time)</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">GHS {{ number_format($revenueStats['total_revenue'] ?? 0, 2) }}</p>
            </div>
            <div class="bg-rose-100 p-3 rounded-lg">
                <i class="fas fa-chart-pie text-rose-600 text-xl"></i>
            </div>
        </div>
    </div>-->

    






    </div>

    <!-- Recent Transactions Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="mb-3 sm:mb-0">
                    <h2 class="text-xl font-semibold text-gray-800">Recent Orders</h2>
                    <p class="text-gray-600 text-sm"><a href="#" class="btn btn-sm btn-primary">
                        View All Orders
                    </a></p>
                </div>
                
            </div>
        </div>

        <div class="responsive-table-wrapper">
            <table class="responsive-table">
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>Customer</th>
                        <th>Recipient Phone</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Data (GIG)</th>
                        <th>Status</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <!-- Paste all your original <tr> rows here -->
                    <!-- Example first row -->
                       @forelse($recentOrders as $order)
                    <tr>
                        <td>#{{ $order->transaction_id ?? 'N/A' }}</td>
                        <td>{{ $order->customer_name?? 'N/A' }}</td>
                        <td>{{ $order->phone ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y') }}</td>
                        <td class="font-semibold">GHS {{ number_format($order->price, 2) }}</td>
                       <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge badge-info mr-2">{{ $order->network ?? 'N/A' }}</span>
                                            <span class="font-weight-bold">{{ $order->size ?? '0' }} </span>
                                        </div>
                                    </td>
                        <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'processing' => 'info',
                                                'completed' => 'success',
                                                'failed' => 'danger',
                                                'cancelled' => 'secondary'
                                            ];
                                            $color = $statusColors[$order->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $color }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-2x mb-3"></i>
                                            <p>No orders found</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination 
        <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-gray-600 mb-3 sm:mb-0">
                    Showing <span class="font-medium">5</span> of <span class="font-medium">124</span> transactions
                </div>
                <div class="flex space-x-2">
                    <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 flex items-center">
                        <i class="fas fa-chevron-left mr-1"></i> Previous
                    </button>
                    <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm bg-primary text-white hover:bg-secondary">1</button>
                    <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">2</button>
                    <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">3</button>
                    <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 flex items-center">
                        Next <i class="fas fa-chevron-right ml-1"></i>
                    </button>
                </div>
            </div>
        </div>-->
    </div>

    

    <!-- Footer Note -->
    <div class="mt-8 text-center text-gray-500 text-sm">
        <p>Dashboard updated just now • <span class="text-primary">Last sync: {{ now()->format('F j, Y \a\t g:i A') }}</span></p>
    </div>
@push('styles')
<style>
    .card {
        border-radius: 10px;
    }
    
    .badge {
        font-size: 0.85em;
        padding: 0.5em 0.8em;
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        color: #495057;
        background-color: #f8f9fc;
    }
    
    .table td {
        vertical-align: middle;
    }
</style>
@endpush
     
@endsection
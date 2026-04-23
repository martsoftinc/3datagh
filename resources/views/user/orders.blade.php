@extends('user.layout')

@section('content')

{{-- resources/views/user/orders.blade.php --}}
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Order History</h1>
                    <p class="mt-2 text-sm text-gray-500">View and manage your past orders</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary-variant focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        <i class="ri-arrow-left-line mr-2"></i>
                        Back to Packages
                    </a>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 p-6">
            <form method="GET" action="{{ route('orders.index') }}" id="ordersFilterForm">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                    <!-- Date Filter -->
                    <div>
                        <label for="date_filter" class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                        <select name="date_filter" id="date_filter" class="filter-pill w-full" onchange="handleDateFilter()">
                            <option value="all" {{ request('date_filter', 'all') === 'all' ? 'selected' : '' }}>All Time</option>
                            <option value="today" {{ request('date_filter') === 'today' ? 'selected' : '' }}>Today</option>
                            <option value="yesterday" {{ request('date_filter') === 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                            <option value="this_week" {{ request('date_filter') === 'this_week' ? 'selected' : '' }}>This Week</option>
                            <option value="this_month" {{ request('date_filter') === 'this_month' ? 'selected' : '' }}>This Month</option>
                            <option value="last_month" {{ request('date_filter') === 'last_month' ? 'selected' : '' }}>Last Month</option>
                            <option value="custom" {{ request('date_filter') === 'custom' ? 'selected' : '' }}>Custom Range</option>
                        </select>
                    </div>

                    <!-- Custom Date Range (Hidden by default) -->
                    <div id="customDateRange" class="grid grid-cols-2 gap-2 lg:col-span-2" style="display: none;">
                        <div>
                            <label for="from_date" class="block text-xs font-medium text-gray-700 mb-1">From</label>
                            <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                        </div>
                        <div>
                            <label for="to_date" class="block text-xs font-medium text-gray-700 mb-1">To</label>
                            <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label for="status_filter" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status_filter" id="status_filter" class="filter-pill w-full">
                            <option value="all" {{ request('status_filter', 'all') === 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="pending" {{ request('status_filter') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ request('status_filter') === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ request('status_filter') === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="failed" {{ request('status_filter') === 'failed' ? 'selected' : '' }}>Failed</option>
                            {{-- Assuming no 'refunded' yet; add if status includes it --}}
                            {{-- <option value="refunded" {{ request('status_filter') === 'refunded' ? 'selected' : '' }}>Refunded</option> --}}
                        </select>
                    </div>

                    <!-- Network Filter -->
                    <div>
                        <label for="network_filter" class="block text-sm font-medium text-gray-700 mb-2">Network</label>
                        <select name="network_filter" id="network_filter" class="filter-pill w-full">
                            <option value="all" {{ request('network_filter', 'all') === 'all' ? 'selected' : '' }}>All Networks</option>
                            <option value="mtn" {{ request('network_filter') === 'mtn' ? 'selected' : '' }}>MTN</option>
                            <option value="telecel" {{ request('network_filter') === 'telecel' ? 'selected' : '' }}>Telecel</option>
                            <option value="airtel-bigtime" {{ request('network_filter') === 'airtel-bigtime' ? 'selected' : '' }}>Airtel BigTime</option>
                            <option value="airtel-ishare" {{ request('network_filter') === 'airtel-ishare' ? 'selected' : '' }}>Airtel iShare</option>
                        </select>
                    </div>
                </div>

                <!-- Search by Phone -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1 relative">
                        <label for="search" class="sr-only">Search by Phone Number</label>
                        <input type="text" name="search" id="search" placeholder="Search by phone number (e.g., 0241234567)" value="{{ request('search') }}" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        <i class="ri-search-line absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    <button type="submit" class="px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary-variant focus:outline-none focus:ring-2 focus:ring-primary font-medium transition-colors">
                        <i class="ri-search-eye-line mr-2"></i>
                        Filter
                    </button>
                    @if(request()->hasAny(['date_filter', 'status_filter', 'network_filter', 'search']))
                        <a href="{{ route('orders.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition-colors">Clear All</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Filter Counts (Optional: Show quick stats) -->
        @if(isset($filterCounts))
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 text-center">
                    <p class="text-sm text-gray-600">All Orders</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $filterCounts['all'] ?? 0 }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 text-center">
                    <p class="text-sm text-gray-600">Today</p>
                    <p class="text-2xl font-bold text-primary">{{ $filterCounts['today'] ?? 0 }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 text-center">
                    <p class="text-sm text-gray-600">This Month</p>
                    <p class="text-2xl font-bold text-primary">{{ $filterCounts['this_month'] ?? 0 }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 text-center">
                    <p class="text-sm text-gray-600">Pending</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $filterCounts['pending'] ?? 0 }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 text-center">
                    <p class="text-sm text-gray-600">Completed</p>
                    <p class="text-2xl font-bold text-green-600">{{ $filterCounts['completed'] ?? 0 }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 text-center">
                    <p class="text-sm text-gray-600">Failed</p>
                    <p class="text-2xl font-bold text-red-600">{{ $filterCounts['failed'] ?? 0 }}</p>
                </div>
            </div>
        @endif

        <!-- Orders Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transaction ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Network</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bundle Size</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recipient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <!--<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>-->
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($orders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $order->transaction_id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <span class="network-{{ $order->network }}">{{ ucwords(str_replace('-', ' ', $order->network)) }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $order->size }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    ₵ {{ number_format($order->price, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $order->recipient_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="status-badge status-{{ $order->status }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $order->created_at->format('M d, Y H:i') }}
                                </td><!--
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('orders.details', $order->id) }}" class="text-primary hover:text-primary-variant">
                                        <i class="ri-eye-line mr-1"></i>View
                                    </a>
                                </td> -->
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                    <i class="ri-inbox-line text-4xl mb-4 block text-gray-300"></i>
                                    <p class="text-lg">No orders found</p>
                                    <p class="text-sm">Try adjusting your filters or create your first order.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    {{ $orders->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function handleDateFilter() {
        const dateFilter = document.getElementById('date_filter').value;
        const customRange = document.getElementById('customDateRange');
        if (dateFilter === 'custom') {
            customRange.style.display = 'grid';
        } else {
            customRange.style.display = 'none';
            // Clear custom dates if not selected
            document.getElementById('from_date').value = '';
            document.getElementById('to_date').value = '';
        }
    }

    // Initialize on load
    document.addEventListener('DOMContentLoaded', handleDateFilter);

    // Auto-submit form on filter changes (optional, for better UX)
    document.querySelectorAll('#date_filter, #status_filter, #network_filter, #from_date, #to_date, #search').forEach(el => {
        el.addEventListener('change', () => {
            document.getElementById('ordersFilterForm').submit();
        });
    });
</script>         

@endsection
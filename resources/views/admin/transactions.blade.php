@extends('admin.layout')

@section('title', 'Transactions by Users')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Transactions by Users</h1>
            <p class="text-gray-600 mt-1">View and filter transactions by users</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button id="openFilterBtn" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                <i class="fas fa-filter mr-2"></i>
                Filter Transactions
            </button>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalUsers }}</p>
                </div>
                <div class="p-3 bg-blue-50 rounded-lg">
                    <i class="fas fa-users text-blue-500 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-500">
                    <i class="fas fa-user-check text-green-500 mr-1"></i>
                    <span>{{ $activeUsers }} active (30 days)</span>
                </div>
            </div>
        </div>

        <!-- Filtered Transactions -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Filtered Transactions</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $summary->total_count ?? 0 }}</p>
                    <p class="text-sm text-gray-500 mt-1">
                        Amount: ₵{{ number_format($summary->total_amount ?? 0, 2) }}
                    </p>
                </div>
                <div class="p-3 bg-green-50 rounded-lg">
                    <i class="fas fa-exchange-alt text-green-500 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-500">
                    <span>Showing filtered results</span>
                </div>
            </div>
        </div>

        <!-- Successful Transactions -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Successful</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $summary->successful_count ?? 0 }}</p>
                </div>
                <div class="p-3 bg-green-50 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-500">
                    <i class="fas fa-spinner text-yellow-500 mr-1"></i>
                    <span>{{ $summary->pending_count ?? 0 }} pending</span>
                </div>
            </div>
        </div>

        <!-- Failed Transactions -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Failed</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $summary->failed_count ?? 0 }}</p>
                </div>
                <div class="p-3 bg-red-50 rounded-lg">
                    <i class="fas fa-times-circle text-red-500 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-500">
                    <span>Failed transactions</span>
                </div>
            </div>
        </div>
    </div>

    <!-- User Statistics -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Top Users by Transactions</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Transactions</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Amount</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Average per Transaction</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Transaction</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($userStats->take(10) as $user)
                    @php
                        $avgAmount = $user->total_transactions > 0 ? $user->total_spent / $user->total_transactions : 0;
                    @endphp
                    <tr>
                        <td class="px-4 py-4">
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3b82f6&color=fff" 
                                     alt="{{ $user->name }}" class="w-8 h-8 rounded-full">
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-lg font-bold text-gray-900">{{ $user->total_transactions }}</div>
                            <div class="text-xs text-gray-500">transactions</div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-lg font-bold text-primary">₵{{ number_format($user->total_spent ?? 0, 2) }}</div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-sm text-gray-900">₵{{ number_format($avgAmount, 2) }}</div>
                        </td>
                        <td class="px-4 py-4">
                            @if($user->last_transaction)
                            <div class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($user->last_transaction)->format('M d, Y') }}</div>
                            <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($user->last_transaction)->diffForHumans() }}</div>
                            @else
                            <span class="text-gray-400">No transactions</span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <button data-user-id="{{ $user->id }}" 
                                    class="filter-by-user-btn inline-flex items-center px-3 py-1 border border-gray-300 rounded-lg text-xs font-medium text-gray-700 bg-white hover:bg-gray-50">
                                <i class="fas fa-filter mr-1"></i>
                                Filter
                            </button>
                            <a href="/admin/transactions/users/{{ $user->id }}" 
                               class="ml-2 inline-flex items-center px-3 py-1 border border-gray-300 rounded-lg text-xs font-medium text-gray-700 bg-white hover:bg-gray-50">
                                <i class="fas fa-user mr-1"></i>
                                View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-users text-4xl mb-4 text-gray-300"></i>
                            <p class="text-lg">No user data available</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Filter Transactions</h2>
        <form id="filterForm" method="GET" action="{{ request()->url() }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- User Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search User</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input type="text" 
                               name="user_search" 
                               value="{{ request('user_search') }}"
                               placeholder="Name, email, or phone"
                               class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                </div>
                
                <!-- User Select -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select User</label>
                    <select name="user_id" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Transaction Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Transaction Type</label>
                    <select name="type" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">All Types</option>
                        <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>Deposit</option>
                        <option value="withdrawal" {{ request('type') == 'withdrawal' ? 'selected' : '' }}>Withdrawal</option>
                        <option value="payment" {{ request('type') == 'payment' ? 'selected' : '' }}>Payment</option>
                        <option value="refund" {{ request('type') == 'refund' ? 'selected' : '' }}>Refund</option>
                        <option value="transfer" {{ request('type') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                    </select>
                </div>
                
                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">All Status</option>
                        <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Date Range -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">From</label>
                            <input type="date" name="start_date" 
                                   value="{{ request('start_date') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">To</label>
                            <input type="date" name="end_date" 
                                   value="{{ request('end_date') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex items-end space-x-3">
                    <button type="submit" 
                            class="flex-1 bg-primary hover:bg-secondary text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center">
                        <i class="fas fa-search mr-2"></i> Apply Filters
                    </button>
                    <a href="{{ request()->url() }}" 
                       class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center">
                        <i class="fas fa-redo mr-2"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- All Transactions Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Filtered Transactions</h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Showing {{ $allTransactions->firstItem() ?? 0 }}-{{ $allTransactions->lastItem() ?? 0 }} of {{ $allTransactions->total() }} transactions
                    </p>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="flex items-center space-x-3">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                            <input type="search" 
                                   id="searchTransactions" 
                                   placeholder="Search in results..."
                                   class="pl-10 w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <span class="text-sm text-gray-500">
                            <i class="fas fa-filter text-primary mr-1"></i>
                            {{ request('user_id') ? 'Filtered by user' : (request('user_search') ? 'Search: ' . request('user_search') : 'All users') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="responsive-table-wrapper">
            <table class="responsive-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Reference</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>User Balance</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allTransactions as $transaction)
                    <tr data-transaction-id="{{ $transaction->id }}" data-user-id="{{ $transaction->user_id }}">
                        <!-- ID -->
                        <td class="font-semibold">#{{ $transaction->id }}</td>
                        
                        <!-- User -->
                        <td>
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($transaction->user_name) }}&background=3b82f6&color=fff" 
                                     alt="{{ $transaction->user_name }}" class="w-8 h-8 rounded-full">
                                <div class="ml-3">
                                    <div class="font-medium">{{ $transaction->user_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $transaction->user_email }}</div>
                                    @if($transaction->user_phone)
                                    <div class="text-xs text-gray-500">{{ $transaction->user_phone }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        
                        <!-- Reference -->
                        <td>
                            <div class="font-mono text-sm bg-gray-50 px-2 py-1 rounded">
                                {{ $transaction->reference }}
                            </div>
                        </td>
                        
                        <!-- Type -->
                        <td>
                            @php
                                $typeColors = [
                                    'deposit' => 'bg-blue-100 text-blue-800',
                                    'withdrawal' => 'bg-red-100 text-red-800',
                                    'payment' => 'bg-green-100 text-green-800',
                                    'refund' => 'bg-yellow-100 text-yellow-800',
                                    'transfer' => 'bg-purple-100 text-purple-800'
                                ];
                                $typeColor = $typeColors[$transaction->type] ?? 'bg-gray-100 text-gray-800';
                                $typeIcons = [
                                    'deposit' => 'fa-arrow-down',
                                    'withdrawal' => 'fa-arrow-up',
                                    'payment' => 'fa-shopping-cart',
                                    'refund' => 'fa-undo',
                                    'transfer' => 'fa-exchange-alt'
                                ];
                                $typeIcon = $typeIcons[$transaction->type] ?? 'fa-question';
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $typeColor }}">
                                <i class="fas {{ $typeIcon }} mr-1"></i>
                                {{ ucfirst($transaction->type) }}
                            </span>
                        </td>
                        
                        <!-- Amount -->
                        <td>
                            <div class="font-bold {{ in_array($transaction->type, ['deposit', 'refund']) ? 'text-green-600' : 'text-red-600' }}">
                                {{ in_array($transaction->type, ['deposit', 'refund']) ? '+' : '-' }}₵{{ number_format($transaction->amount, 2) }}
                            </div>
                        </td>
                        
                        <!-- Payment Method -->
                        <td>
                            @php
                                $methodIcons = [
                                    'card' => 'fa-credit-card',
                                    'bank' => 'fa-university',
                                    'mobile_money' => 'fa-mobile-alt',
                                    'wallet' => 'fa-wallet',
                                    'cash' => 'fa-money-bill'
                                ];
                                $methodIcon = $methodIcons[$transaction->payment_method] ?? 'fa-question';
                            @endphp
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                <i class="fas {{ $methodIcon }} mr-1"></i>
                                {{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}
                            </span>
                        </td>
                        
                        <!-- Date -->
                        <td>
                            <div class="flex flex-col">
                                <span class="text-sm">{{ \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y') }}</span>
                                <small class="text-gray-500 text-xs">
                                    {{ \Carbon\Carbon::parse($transaction->created_at)->format('h:i A') }}
                                </small>
                            </div>
                        </td>
                        
                        <!-- Status -->
                        <td>
                            @php
                                $statusConfig = [
                                    'success' => ['color' => 'bg-green-100 text-green-800', 'icon' => 'fa-check-circle'],
                                    'pending' => ['color' => 'bg-yellow-100 text-yellow-800', 'icon' => 'fa-clock'],
                                    'failed' => ['color' => 'bg-red-100 text-red-800', 'icon' => 'fa-times-circle'],
                                    'cancelled' => ['color' => 'bg-gray-100 text-gray-800', 'icon' => 'fa-ban']
                                ];
                                $config = $statusConfig[$transaction->status] ?? $statusConfig['pending'];
                            @endphp
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $config['color'] }}">
                                <i class="fas {{ $config['icon'] }} mr-1"></i>
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                        
                        <!-- User Balance -->
                        <td>
                            <div class="font-bold text-gray-900">₵{{ number_format($transaction->user_balance, 2) }}</div>
                            <div class="text-xs text-gray-500">Current balance</div>
                        </td>
                        
                        <!-- Actions -->
                        <td>
                            <div class="flex items-center space-x-2">
                                <!--
                                <button data-action="view" data-transaction-id="{{ $transaction->id }}" 
                                        class="view-transaction-btn text-blue-600 hover:text-blue-900 p-1 rounded-lg hover:bg-blue-50 transition">
                                    <i class="fas fa-eye"></i>
                                </button> -->
                                <button data-user-id="{{ $transaction->user_id }}" 
                                        class="filter-user-btn text-green-600 hover:text-green-900 p-1 rounded-lg hover:bg-green-50 transition"
                                        title="Filter by this user">
                                    <i class="fas fa-filter"></i>
                                </button><!--
                                <a href="/admin/users/{{ $transaction->user_id }}" 
                                   class="text-purple-600 hover:text-purple-900 p-1 rounded-lg hover:bg-purple-50 transition"
                                   title="View user profile">
                                    <i class="fas fa-user"></i> 
                                </a>-->
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-8">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-exchange-alt text-4xl text-gray-300 mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-700 mb-2">No transactions found</h3>
                                <p class="text-gray-500">
                                    @if(request('user_id') || request('user_search'))
                                    No transactions match your filters
                                    @else
                                    No transactions have been recorded yet
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($allTransactions->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $allTransactions->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const searchInput = document.getElementById('searchTransactions');
    const filterForm = document.getElementById('filterForm');
    const userSelect = document.querySelector('select[name="user_id"]');
    const userSearchInput = document.querySelector('input[name="user_search"]');
    
    // Search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr[data-transaction-id]');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
    
    // Filter by user from table button
    document.querySelectorAll('.filter-user-btn, .filter-by-user-btn').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.dataset.userId;
            if (userId) {
                if (userSelect) {
                    userSelect.value = userId;
                }
                if (userSearchInput) {
                    userSearchInput.value = '';
                }
                filterForm.submit();
            }
        });
    });
    
    // Clear user search when selecting from dropdown
    if (userSelect) {
        userSelect.addEventListener('change', function() {
            if (this.value && userSearchInput) {
                userSearchInput.value = '';
            }
        });
    }
    
    // Clear dropdown when typing in search
    if (userSearchInput) {
        userSearchInput.addEventListener('input', function() {
            if (this.value && userSelect) {
                userSelect.value = '';
            }
        });
    }
    
    // View transaction
    document.querySelectorAll('.view-transaction-btn').forEach(button => {
        button.addEventListener('click', function() {
            const transactionId = this.dataset.transactionId;
            window.location.href = `/admin/transactions/${transactionId}`;
        });
    });
    
    // Auto-submit form when filters change (optional)
    const autoSubmitFilters = document.querySelectorAll('select[name], input[name="start_date"], input[name="end_date"]');
    autoSubmitFilters.forEach(element => {
        element.addEventListener('change', function() {
            // Small delay to allow multiple changes
            setTimeout(() => {
                filterForm.submit();
            }, 500);
        });
    });
});
</script>
@endsection
{{-- Optimized Mobile-Responsive Admin Orders Page --}}
@extends('admin.layout')

@section('title', 'Manage Orders')

@section('content')
<div class="space-y-4 md:space-y-6">
    {{-- Header and Stats --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div class="text-center md:text-left">
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">Manage Orders</h1>
            <p class="text-sm text-gray-600 mt-1">View, search, filter, and manage all orders</p>
        </div>
        <div class="flex justify-center md:justify-end">
            <button onclick="openCreateModal()" 
                    class="w-full md:w-auto bg-primary hover:bg-secondary text-white font-medium py-2.5 px-5 rounded-lg transition duration-200 flex items-center justify-center text-sm md:text-base shadow-sm">
                <i class="fas fa-plus mr-2"></i> Create Order
            </button>
        </div>
    </div>

    {{-- Quick Stats Cards: 2x2 on mobile, 4 across on desktop --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
        <div class="bg-white rounded-xl shadow-sm p-3 md:p-5">
            <div class="flex items-center">
                <div class="p-2 md:p-3 rounded-lg bg-blue-50">
                    <i class="fas fa-shopping-cart text-blue-600 text-base md:text-xl"></i>
                </div>
                <div class="ml-3 md:ml-4">
                    <p class="text-xs md:text-sm font-medium text-gray-600">Total Orders</p>
                    <p class="text-lg md:text-2xl font-bold text-gray-900">{{ $totalOrders }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-3 md:p-5">
            <div class="flex items-center">
                <div class="p-2 md:p-3 rounded-lg bg-yellow-50">
                    <i class="fas fa-clock text-yellow-600 text-base md:text-xl"></i>
                </div>
                <div class="ml-3 md:ml-4">
                    <p class="text-xs md:text-sm font-medium text-gray-600">Pending</p>
                    <p class="text-lg md:text-2xl font-bold text-gray-900">{{ $pendingOrders }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-3 md:p-5">
            <div class="flex items-center">
                <div class="p-2 md:p-3 rounded-lg bg-green-50">
                    <i class="fas fa-check-circle text-green-600 text-base md:text-xl"></i>
                </div>
                <div class="ml-3 md:ml-4">
                    <p class="text-xs md:text-sm font-medium text-gray-600">Completed</p>
                    <p class="text-lg md:text-2xl font-bold text-gray-900">{{ $completedOrders }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-3 md:p-5">
            <div class="flex items-center">
                <div class="p-2 md:p-3 rounded-lg bg-purple-50">
                    <i class="fas fa-money-bill-wave text-purple-600 text-base md:text-xl"></i>
                </div>
                <div class="ml-3 md:ml-4">
                    <p class="text-xs md:text-sm font-medium text-gray-600">Revenue</p>
                    <p class="text-sm md:text-2xl font-bold text-gray-900 truncate">₵{{ number_format($totalRevenue, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Search and Filter Card --}}
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-4 md:p-6 border-b border-gray-200">
            <h2 class="text-base md:text-lg font-semibold text-gray-900">Search & Filter Orders</h2>
        </div>
        
        <div class="p-4 md:p-6">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="space-y-4">
                {{-- Mobile: Stack vertically, Desktop: 4 columns --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Search Customer</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400 text-sm"></i>
                            </div>
                            <input type="text" 
                                   name="search_customer" 
                                   value="{{ request('search_customer') }}"
                                   placeholder="Name or email"
                                   class="pl-9 md:pl-10 w-full px-3 md:px-4 py-2 text-sm md:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Transaction ID</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-receipt text-gray-400 text-sm"></i>
                            </div>
                            <input type="text" 
                                   name="search_transaction" 
                                   value="{{ request('search_transaction') }}"
                                   placeholder="Transaction ID"
                                   class="pl-9 md:pl-10 w-full px-3 md:px-4 py-2 text-sm md:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Network</label>
                        <select name="network" 
                                class="w-full px-3 md:px-4 py-2 text-sm md:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">All Networks</option>
                            <option value="MTN" {{ request('network') == 'MTN' ? 'selected' : '' }}>MTN</option>
                            <option value="Airteltigo" {{ request('network') == 'Airteltigo' ? 'selected' : '' }}>Airteltigo</option>
                            <option value="Telecel" {{ request('network') == 'Telecel' ? 'selected' : '' }}>Telecel</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Status</label>
                        <select name="status" 
                                class="w-full px-3 md:px-4 py-2 text-sm md:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">From Date</label>
                        <input type="date" 
                               name="from_date" 
                               value="{{ request('from_date') }}"
                               class="w-full px-3 md:px-4 py-2 text-sm md:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">To Date</label>
                        <input type="date" 
                               name="to_date" 
                               value="{{ request('to_date') }}"
                               class="w-full px-3 md:px-4 py-2 text-sm md:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <div class="flex items-end">
                        <div class="flex flex-col sm:flex-row gap-2 w-full">
                            <button type="submit" 
                                    class="w-full bg-primary hover:bg-secondary text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center text-sm">
                                <i class="fas fa-search mr-2"></i> Search
                            </button>
                            <a href="{{ route('admin.orders.index') }}" 
                               class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center text-sm">
                                <i class="fas fa-redo mr-2"></i> Reset
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Hidden bulk update form --}}
    <form id="bulkUpdateForm" action="{{ route('admin.orders.bulkUpdate') }}" method="POST" class="hidden">
        @csrf
        @method('PATCH')
        <div id="bulkOrderIds"></div>
        <input type="hidden" name="status" id="bulkStatusInput">
    </form>

    {{-- Orders Table Card --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        {{-- Header with sorting and bulk actions --}}
        <div class="p-4 md:px-6 md:py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base md:text-lg font-semibold text-gray-900">All Orders</h2>
                <p class="text-xs md:text-sm text-gray-600 mt-1">
                    {{ $orders->total() }} orders • {{ $orders->firstItem() ?? 0 }}-{{ $orders->lastItem() ?? 0 }}
                </p>
            </div>
            
            <div class="flex flex-wrap items-center gap-3">
                {{-- Sort By --}}
                <div class="flex items-center gap-2">
                    <span class="text-xs md:text-sm text-gray-600 whitespace-nowrap">Sort:</span>
                    <select id="sortSelect" 
                            onchange="window.location.href = this.value"
                            class="px-2 md:px-3 py-1 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low</option>
                    </select>
                </div>

                {{-- Bulk Actions --}}
                <div class="flex items-center gap-2">
                    <span class="text-xs md:text-sm text-gray-600 whitespace-nowrap">
                        Bulk: <span id="selectedCount" class="font-semibold text-indigo-600">0</span>
                    </span>
                    <select id="bulkStatusSelect"
                            class="px-2 md:px-3 py-1 text-sm border border-gray-300 rounded-lg">
                        <option value="">Set Status</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="failed">Failed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <button onclick="applyBulkStatus()"
                            class="px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs md:text-sm font-medium rounded-lg transition">
                        Apply
                    </button>
                </div>
            </div>
        </div>
        
        {{-- Responsive Table: Horizontal scroll on mobile, normal on desktop --}}
        <div class="overflow-x-auto -mx-4 md:mx-0">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="pl-4 md:pl-6 pr-3 py-3 text-left text-xs md:text-sm font-semibold text-gray-900 w-10">
                                    <input type="checkbox" id="selectAll"
                                           onclick="bulkSelectAll(this)"
                                           class="rounded border-gray-300 text-primary focus:ring-primary cursor-pointer">
                                </th>
                                <th scope="col" class="px-3 py-3 text-left text-xs md:text-sm font-semibold text-gray-900">ID</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs md:text-sm font-semibold text-gray-900">Transaction</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs md:text-sm font-semibold text-gray-900">Customer</th>
                                {{-- Phone column: visible on all screens now --}}
                                <th scope="col" class="px-3 py-3 text-left text-xs md:text-sm font-semibold text-gray-900">Phone</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs md:text-sm font-semibold text-gray-900">Date</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs md:text-sm font-semibold text-gray-900">Network</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs md:text-sm font-semibold text-gray-900">Data</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs md:text-sm font-semibold text-gray-900">Amount</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs md:text-sm font-semibold text-gray-900">Status</th>
                                <th scope="col" class="relative py-3 pl-3 pr-4 md:pr-6 text-right text-xs md:text-sm font-semibold text-gray-900">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($orders as $order)
                            <tr class="order-row hover:bg-gray-50 transition">
                                <td class="whitespace-nowrap pl-4 md:pl-6 pr-3 py-3">
                                    <input type="checkbox"
                                           name="order_ids[]"
                                           value="{{ $order->id }}"
                                           onclick="bulkRowClick(this)"
                                           class="order-checkbox rounded border-gray-300 text-primary focus:ring-primary cursor-pointer">
                                </td>
                                <td class="whitespace-nowrap px-3 py-3 text-sm font-semibold text-gray-900">#{{ $order->id }}</td>
                                <td class="whitespace-nowrap px-3 py-3 text-xs md:text-sm">
                                    <span class="font-mono bg-gray-50 px-2 py-1 rounded text-gray-700">{{ $order->transaction_id ?? 'N/A' }}</span>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-gray-900">{{ $order->customer_name ?? 'Guest' }}</span>
                                        @if($order->customer_email && $order->customer_email !== 'No email')
                                        <span class="text-xs text-gray-500 hidden md:inline">{{ $order->customer_email }}</span>
                                        @endif
                                    </div>
                                </td>
                                {{-- Phone number cell: clearly visible on mobile --}}
                                <td class="whitespace-nowrap px-3 py-3 text-sm font-mono font-medium text-gray-700">
                                    {{ $order->recipient_number ?? 'N/A' }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-3 text-sm">
                                    <div class="flex flex-col">
                                        <span>{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y') }}</span>
                                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($order->created_at)->format('h:i A') }}</span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3">
                                    <span class="inline-flex items-center px-2 md:px-3 py-0.5 md:py-1 rounded-full text-xs md:text-sm font-medium 
                                        {{ $order->network == 'MTN' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $order->network == 'Airteltigo' ? 'bg-red-100 text-red-800' : '' }}
                                        {{ $order->network == 'Telecel' ? 'bg-purple-100 text-purple-800' : '' }}">
                                        {{ $order->network }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3 text-sm font-semibold">{{ $order->size }}</td>
                                <td class="whitespace-nowrap px-3 py-3 text-sm font-bold text-primary">₵{{ number_format($order->price, 2) }}</td>
                                <td class="whitespace-nowrap px-3 py-3">
                                    @php
                                        $statusConfig = [
                                            'pending'    => ['color' => 'bg-yellow-100 text-yellow-800', 'icon' => 'fa-clock'],
                                            'processing' => ['color' => 'bg-blue-100 text-blue-800',   'icon' => 'fa-sync-alt'],
                                            'completed'  => ['color' => 'bg-green-100 text-green-800',  'icon' => 'fa-check-circle'],
                                            'failed'     => ['color' => 'bg-red-100 text-red-800',      'icon' => 'fa-times-circle'],
                                            'cancelled'  => ['color' => 'bg-gray-100 text-gray-800',    'icon' => 'fa-ban'],
                                        ];
                                        $config = $statusConfig[$order->status] ?? $statusConfig['pending'];
                                    @endphp
                                    <span class="inline-flex items-center px-2 md:px-3 py-0.5 md:py-1 rounded-full text-xs md:text-sm font-medium {{ $config['color'] }}">
                                        <i class="fas {{ $config['icon'] }} mr-1 text-xs"></i>
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap py-3 pl-3 pr-4 md:pr-6 text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-1 md:gap-2">
                                        <button onclick="openEditModal({{ $order->id }})" 
                                                class="text-blue-600 hover:text-blue-900 p-1.5 md:p-2 rounded-lg hover:bg-blue-50 transition">
                                            <i class="fas fa-edit text-sm md:text-base"></i>
                                            <span class="sr-only">Edit</span>
                                        </button>
                                        
                                        <button onclick="confirmDelete({{ $order->id }})" 
                                                class="text-red-600 hover:text-red-900 p-1.5 md:p-2 rounded-lg hover:bg-red-50 transition">
                                            <i class="fas fa-trash text-sm md:text-base"></i>
                                            <span class="sr-only">Delete</span>
                                        </button>
                                        
                                        <a href="{{ route('admin.orders.show', $order->id) }}" 
                                           class="text-gray-600 hover:text-gray-900 p-1.5 md:p-2 rounded-lg hover:bg-gray-50 transition">
                                            <i class="fas fa-eye text-sm md:text-base"></i>
                                            <span class="sr-only">View</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="text-center py-12">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                                        <h3 class="text-lg font-medium text-gray-700 mb-2">No orders found</h3>
                                        <p class="text-gray-500 mb-4">No orders match your search criteria</p>
                                        <a href="{{ route('admin.orders.index') }}" 
                                           class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition text-sm">
                                            Clear Filters
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        {{-- Pagination --}}
        @if($orders->hasPages())
        <div class="px-4 md:px-6 py-4 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="text-xs md:text-sm text-gray-700 text-center sm:text-left">
                    Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }}
                </div>
                <div class="flex justify-center">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Create Order Modal --}}
<div id="createOrderModal" class="modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black bg-opacity-50 overflow-y-auto">
    <div class="modal-content bg-white rounded-xl max-w-lg w-full mx-auto shadow-xl my-8">
        <div class="flex justify-between items-center p-5 border-b border-gray-200">
            <h3 class="text-lg md:text-xl font-bold text-gray-900">Create New Order</h3>
            <button onclick="closeModal('createOrderModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl md:text-2xl"></i>
            </button>
        </div>
        
        <form id="createOrderForm" action="{{ route('admin.orders.store') }}" method="POST" class="p-5">
            @csrf
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Customer</label>
                        <select name="user_id" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                            <option value="">Select Customer</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Network</label>
                        <select name="network" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                            <option value="">Select Network</option>
                            <option value="MTN">MTN</option>
                            <option value="Airteltigo">Airteltigo</option>
                            <option value="Telecel">Telecel</option>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Data Size (GB)</label>
                        <input type="text" name="size" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" placeholder="e.g., 1.5GB">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (₵)</label>
                        <input type="number" name="price" step="0.01" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" placeholder="0.00">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Recipient Phone Number</label>
                    <input type="tel" name="recipient_number" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" placeholder="e.g., 0541234567">
                    <p class="text-xs text-gray-500 mt-1">Phone number will be displayed prominently on mobile</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Volume (Hubnet)</label>
                    <input type="text" name="volume" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" placeholder="e.g., 1000">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Transaction ID</label>
                    <input type="text" name="transaction_id" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" placeholder="Optional">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea name="notes" rows="3" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" placeholder="Additional notes"></textarea>
                </div>
            </div>
            
            <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <button type="button" onclick="closeModal('createOrderModal')" class="px-5 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-sm">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition text-sm">
                    Create Order
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Order Modal --}}
<div id="editOrderModal" class="modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black bg-opacity-50 overflow-y-auto">
    <div class="modal-content bg-white rounded-xl max-w-lg w-full mx-auto shadow-xl my-8">
        <div class="flex justify-between items-center p-5 border-b border-gray-200">
            <h3 class="text-lg md:text-xl font-bold text-gray-900">Edit Order <span id="editOrderId"></span></h3>
            <button onclick="closeModal('editOrderModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl md:text-2xl"></i>
            </button>
        </div>
        
        <form id="editOrderForm" action="" method="POST" class="p-5">
            @csrf
            @method('PUT')
            <div id="editFormContent">
                <div class="text-center py-8">
                    <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-primary mx-auto"></div>
                    <p class="mt-4 text-gray-600 text-sm">Loading order details...</p>
                </div>
            </div>
            
            <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <button type="button" onclick="closeModal('editOrderModal')" class="px-5 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-sm">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition text-sm">
                    Update Order
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="deleteModal" class="modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black bg-opacity-50 overflow-y-auto">
    <div class="modal-content bg-white rounded-xl max-w-sm w-full mx-auto shadow-xl">
        <div class="text-center p-6">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            
            <h3 class="text-lg font-medium text-gray-900 mb-2">Delete Order</h3>
            <p class="text-gray-500 mb-6 text-sm" id="deleteMessage">
                Are you sure you want to delete this order? This action cannot be undone.
            </p>
            
            <form id="deleteForm" action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-center gap-3">
                    <button type="button" onclick="closeModal('deleteModal')" class="px-5 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-sm">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm">
                        Delete Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    {{-- Mobile-specific adjustments --}}
    @media (max-width: 640px) {
        .modal-content {
            max-width: 95%;
            margin: 1rem auto;
        }
        
        {{-- Make status badges more compact on mobile --}}
        .status-badge {
            font-size: 0.7rem;
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }
        
        {{-- Ensure phone column text is legible --}}
        td:nth-child(5) {
            font-weight: 500;
            letter-spacing: -0.2px;
        }
    }
    
    {{-- Modal backdrop and centering --}}
    .modal {
        transition: opacity 0.2s ease;
    }
    
    .modal.show {
        display: flex !important;
    }
</style>

<script>
    // ─── Bulk Selection ───────────────────────────────────────────────────────
    function bulkRowClick(cb) {
        var boxes   = document.querySelectorAll('.order-checkbox');
        var checked = 0;
        boxes.forEach(function(b) { if (b.checked) checked++; });
        var sa = document.getElementById('selectAll');
        sa.checked       = checked === boxes.length;
        sa.indeterminate = checked > 0 && checked < boxes.length;
        document.getElementById('selectedCount').textContent = checked;
    }

    function bulkSelectAll(sa) {
        var boxes = document.querySelectorAll('.order-checkbox');
        boxes.forEach(function(b) { b.checked = sa.checked; });
        document.getElementById('selectedCount').textContent = sa.checked ? boxes.length : 0;
    }

    function clearSelection() {
        document.querySelectorAll('.order-checkbox').forEach(function(b) { b.checked = false; });
        var sa = document.getElementById('selectAll');
        sa.checked = false;
        sa.indeterminate = false;
        document.getElementById('selectedCount').textContent = 0;
    }

    function applyBulkStatus() {
        var status  = document.getElementById('bulkStatusSelect').value;
        var checked = document.querySelectorAll('.order-checkbox:checked');
        if (!status) { alert('Please select a status to apply.'); return; }
        if (checked.length === 0) { alert('No orders selected.'); return; }
        if (!confirm('Update ' + checked.length + ' order(s) to "' + status + '"?')) return;
        var container = document.getElementById('bulkOrderIds');
        container.innerHTML = '';
        checked.forEach(function(cb) {
            var input = document.createElement('input');
            input.type  = 'hidden';
            input.name  = 'order_ids[]';
            input.value = cb.value;
            container.appendChild(input);
        });
        document.getElementById('bulkStatusInput').value = status;
        document.getElementById('bulkUpdateForm').submit();
    }
    
    // ─── Modal Helper Functions (Placeholders) ────────────────────────────────
    function openCreateModal() {
        document.getElementById('createOrderModal').classList.add('show');
        document.getElementById('createOrderModal').style.display = 'flex';
    }
    
    function openEditModal(orderId) {
        // Implementation for loading order details
        document.getElementById('editOrderModal').classList.add('show');
        document.getElementById('editOrderModal').style.display = 'flex';
        // Additional AJAX load logic would go here
    }
    
    function confirmDelete(orderId) {
        document.getElementById('deleteModal').classList.add('show');
        document.getElementById('deleteModal').style.display = 'flex';
        const form = document.getElementById('deleteForm');
        form.action = '/admin/orders/' + orderId;
    }
    
    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.remove('show');
        modal.style.display = 'none';
    }
    
    // Close modals when clicking outside
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
            event.target.classList.remove('show');
        }
    }
</script>
@endsection
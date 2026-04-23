@extends('admin.layout')

@section('title', 'Manage Orders')

@section('content')
<div class="space-y-6">
    <!-- Header and Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <div class="col-span-1 lg:col-span-3">
            <h1 class="text-2xl font-bold text-gray-900">Manage Orders</h1>
            <p class="text-gray-600 mt-1">View, search, filter, and manage all orders</p>
        </div>
        <div class="col-span-1">
            <button onclick="openCreateModal()" 
                    class="w-full bg-primary hover:bg-secondary text-white font-medium py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center">
                <i class="fas fa-plus mr-2"></i> Create New Order
            </button>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow p-5">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-blue-50">
                    <i class="fas fa-shopping-cart text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalOrders ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow p-5">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-yellow-50">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $pendingOrders ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow p-5">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-green-50">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Completed</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $completedOrders ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow p-5">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-purple-50">
                    <i class="fas fa-money-bill-wave text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-900">${{ number_format($totalRevenue ?? 0, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Card -->
    <div class="bg-white rounded-xl shadow">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Search & Filter Orders</h2>
        </div>
        
        <div class="p-6">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Search by Customer -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search Customer</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" 
                                   name="search_customer" 
                                   value="{{ request('search_customer') }}"
                                   placeholder="Customer name or email"
                                   class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                    </div>
                    
                    <!-- Search by Transaction ID -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Transaction ID</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-receipt text-gray-400"></i>
                            </div>
                            <input type="text" 
                                   name="search_transaction" 
                                   value="{{ request('search_transaction') }}"
                                   placeholder="Search transaction ID"
                                   class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                    </div>
                    
                    <!-- Filter by Network -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Network</label>
                        <select name="network" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">All Networks</option>
                            <option value="MTN" {{ request('network') == 'MTN' ? 'selected' : '' }}>MTN</option>
                            <option value="Airtel" {{ request('network') == 'Airtel' ? 'selected' : '' }}>Airtel</option>
                            <option value="Glo" {{ request('network') == 'Glo' ? 'selected' : '' }}>Glo</option>
                            <option value="9mobile" {{ request('network') == '9mobile' ? 'selected' : '' }}>9mobile</option>
                        </select>
                    </div>
                    
                    <!-- Filter by Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Date Range -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">From Date</label>
                        <input type="date" 
                               name="from_date" 
                               value="{{ request('from_date') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">To Date</label>
                        <input type="date" 
                               name="to_date" 
                               value="{{ request('to_date') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <!-- Search Button -->
                    <div class="flex items-end">
                        <div class="flex space-x-3 w-full">
                            <button type="submit" 
                                    class="flex-1 bg-primary hover:bg-secondary text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center">
                                <i class="fas fa-search mr-2"></i> Search & Filter
                            </button>
                            <a href="{{ route('admin.orders.index') }}" 
                               class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center">
                                <i class="fas fa-redo mr-2"></i> Reset
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">All Orders</h2>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $orders->total() }} orders found • Showing {{ $orders->firstItem() ?? 0 }}-{{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }}
                </p>
            </div>
            
            <div class="mt-3 sm:mt-0">
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-600">Sort by:</span>
                    <select id="sortSelect" 
                            onchange="window.location.href = this.value"
                            class="px-3 py-1 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                            Latest First
                        </option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                            Oldest First
                        </option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                            Price: High to Low
                        </option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                            Price: Low to High
                        </option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="responsive-table-wrapper">
            <table class="responsive-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Transaction ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Date</th>
                        <th>Network</th>
                        <th>Data (GB)</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="font-semibold text-gray-900">#{{ $order->id }}</td>
                        <td>
                            <div class="font-mono text-sm bg-gray-50 px-2 py-1 rounded">
                                {{ $order->transaction_id ?? 'N/A' }}
                            </div>
                        </td>
                        <td>
                            <div class="flex flex-col">
                                <span class="font-medium">{{ $order->customer_name ?? 'Guest Customer' }}</span>
                                @if($order->customer_email && $order->customer_email !== 'No email')
                                <small class="text-gray-500 text-xs">{{ $order->customer_email }}</small>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="font-medium">{{ $order->phone ?? $order->recipient_number ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <div class="flex flex-col">
                                <span>{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y') }}</span>
                                <small class="text-gray-500 text-xs">
                                    {{ \Carbon\Carbon::parse($order->created_at)->format('h:i A') }}
                                </small>
                            </div>
                        </td>
                        <td>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                {{ $order->network == 'MTN' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $order->network == 'Airtel' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $order->network == 'Glo' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $order->network == '9mobile' ? 'bg-purple-100 text-purple-800' : '' }}">
                                {{ $order->network }}
                            </span>
                        </td>
                        <td class="font-semibold">{{ $order->size }} GB</td>
                        <td class="font-bold text-primary">${{ number_format($order->price, 2) }}</td>
                        <td>
                            @php
                                $statusConfig = [
                                    'pending' => ['color' => 'bg-yellow-100 text-yellow-800', 'icon' => 'fa-clock'],
                                    'processing' => ['color' => 'bg-blue-100 text-blue-800', 'icon' => 'fa-sync-alt'],
                                    'completed' => ['color' => 'bg-green-100 text-green-800', 'icon' => 'fa-check-circle'],
                                    'failed' => ['color' => 'bg-red-100 text-red-800', 'icon' => 'fa-times-circle'],
                                    'cancelled' => ['color' => 'bg-gray-100 text-gray-800', 'icon' => 'fa-ban'],
                                ];
                                $config = $statusConfig[$order->status] ?? $statusConfig['pending'];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $config['color'] }}">
                                <i class="fas {{ $config['icon'] }} mr-1"></i>
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="flex items-center space-x-2">
                                <button onclick="openEditModal({{ $order->id }})" 
                                        class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50 transition">
                                    <i class="fas fa-edit"></i>
                                    <span class="sr-only">Edit</span>
                                </button>
                                
                                <button onclick="confirmDelete({{ $order->id }})" 
                                        class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50 transition">
                                    <i class="fas fa-trash"></i>
                                    <span class="sr-only">Delete</span>
                                </button>
                                
                                <a href="{{ route('admin.orders.show', $order->id) }}" 
                                   class="text-gray-600 hover:text-gray-900 p-2 rounded-lg hover:bg-gray-50 transition">
                                    <i class="fas fa-eye"></i>
                                    <span class="sr-only">View</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-8">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-700 mb-2">No orders found</h3>
                                <p class="text-gray-500 mb-4">No orders match your search criteria</p>
                                <a href="{{ route('admin.orders.index') }}" 
                                   class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition">
                                    Clear Filters
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                    Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} results
                </div>
                <div class="flex items-center space-x-2">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Create Order Modal -->
<div id="createOrderModal" class="modal">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">Create New Order</h3>
            <button onclick="closeModal('createOrderModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        
        <form id="createOrderForm" action="{{ route('admin.orders.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Customer</label>
                        <select name="user_id" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Select Customer</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Network</label>
                        <select name="network" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Select Network</option>
                            <option value="MTN">MTN</option>
                            <option value="Airtel">Airtel</option>
                            <option value="Glo">Glo</option>
                            <option value="9mobile">9mobile</option>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Data Size (GB)</label>
                        <input type="text" 
                               name="size" 
                               
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="e.g., 1.5">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price ($)</label>
                        <input type="number" 
                               name="price" 
                               step="0.01"
                               min="0"
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="e.g., 5.99">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recipient Phone Number</label>
                    <input type="text" 
                           name="recipient_number" 
                           required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="e.g., 08012345678">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Transaction ID (Optional)</label>
                    <input type="text" 
                           name="transaction_id" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="Leave empty to auto-generate">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                    <textarea name="notes" 
                              rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                              placeholder="Additional notes about this order"></textarea>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end space-x-3">
                <button type="button" 
                        onclick="closeModal('createOrderModal')"
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition">
                    Create Order
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Order Modal -->
<div id="editOrderModal" class="modal">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">Edit Order <span id="editOrderId"></span></h3>
            <button onclick="closeModal('editOrderModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        
        <form id="editOrderForm" action="" method="POST">
            @csrf
            @method('PUT')
            
            <div id="editFormContent" class="space-y-4">
                <!-- Dynamic content will be loaded here -->
                <div class="text-center py-8">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary mx-auto"></div>
                    <p class="mt-4 text-gray-600">Loading order details...</p>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end space-x-3">
                <button type="button" 
                        onclick="closeModal('editOrderModal')"
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition">
                    Update Order
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-content max-w-md">
        <div class="text-center p-6">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            
            <h3 class="text-lg font-medium text-gray-900 mb-2">Delete Order</h3>
            <p class="text-gray-500 mb-6" id="deleteMessage">
                Are you sure you want to delete this order? This action cannot be undone.
            </p>
            
            <form id="deleteForm" action="" method="POST">
                @csrf
                @method('DELETE')
                
                <div class="flex justify-center space-x-4">
                    <button type="button" 
                            onclick="closeModal('deleteModal')"
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Delete Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Modal styles - CRITICAL FIXES */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .modal.active {
        display: flex;
    }

    .modal-content {
        background-color: white;
        border-radius: 12px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        width: 100%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
        z-index: 1001;
        padding: 24px;
    }

    .modal-content.max-w-md {
        max-width: 480px;
    }

    /* Overlay background - make sure it's behind the modal */
    #overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 999;
        display: none;
    }

    #overlay.active {
        display: block;
    }

    /* Additional custom styles for orders page */
    .modal-content {
        max-height: 85vh;
        overflow-y: auto;
    }
    
    /* Network badge colors */
    .badge-mtn { background-color: #FFD700; color: #000; }
    .badge-airtel { background-color: #FF0000; color: #fff; }
    .badge-glo { background-color: #00FF00; color: #000; }
    .badge-9mobile { background-color: #800080; color: #fff; }
    
    /* Status badge colors */
    .badge-pending { background-color: #FEF3C7; color: #92400E; }
    .badge-processing { background-color: #DBEAFE; color: #1E40AF; }
    .badge-completed { background-color: #D1FAE5; color: #065F46; }
    .badge-failed { background-color: #FEE2E2; color: #991B1B; }
    .badge-cancelled { background-color: #F3F4F6; color: #374151; }
    
    /* Responsive table adjustments */
    @media (max-width: 768px) {
        .responsive-table-wrapper {
            overflow-x: auto;
        }
        
        .responsive-table {
            min-width: 800px;
        }
        
        .responsive-table th:nth-child(2),
        .responsive-table td:nth-child(2),
        .responsive-table th:nth-child(4),
        .responsive-table td:nth-child(4) {
            display: none;
        }
    }
    
    @media (max-width: 640px) {
        .responsive-table th:nth-child(7),
        .responsive-table td:nth-child(7),
        .responsive-table th:nth-child(9),
        .responsive-table td:nth-child(9) {
            display: none;
        }
    }
    
    /* Loading spinner */
    .animate-spin {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>

<script>
// Define global functions - MUST be defined before they're called
function openCreateModal() {
    document.getElementById('createOrderModal').style.display = 'flex';
    document.getElementById('overlay').classList.add('active');
}

function openEditModal(orderId) {
    document.getElementById('editOrderId').textContent = '#' + orderId;
    document.getElementById('editOrderModal').style.display = 'flex';
    document.getElementById('overlay').classList.add('active');
    
    // Load order data via AJAX
    fetch(`/admin/orders/${orderId}/edit`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success && data.order) {
            // Format date for datetime-local input
            const formatDateForInput = (dateString) => {
                if (!dateString) return '';
                const date = new Date(dateString);
                return date.toISOString().slice(0, 16);
            };
            
            // Generate users dropdown options
            let usersOptions = '<option value="">Select Customer</option>';
            if (data.users && data.users.length > 0) {
                data.users.forEach(user => {
                    const selected = data.order.user_id == user.id ? 'selected' : '';
                    usersOptions += `<option value="${user.id}" ${selected}>${user.name} (${user.email})</option>`;
                });
            }
            
            document.getElementById('editFormContent').innerHTML = `
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Customer</label>
                            <select name="user_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                ${usersOptions}
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Network</label>
                            <select name="network" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="MTN" ${data.order.network == 'MTN' ? 'selected' : ''}>MTN</option>
                                <option value="Airtel" ${data.order.network == 'Airtel' ? 'selected' : ''}>Airtel</option>
                                <option value="Glo" ${data.order.network == 'Glo' ? 'selected' : ''}>Glo</option>
                                <option value="9mobile" ${data.order.network == '9mobile' ? 'selected' : ''}>9mobile</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Data Size (GB)</label>
                            <input type="number" 
                                   name="size" 
                                   value="${data.order.size}" 
                                   step="0.1" 
                                   min="0.1" 
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price ($)</label>
                            <input type="number" 
                                   name="price" 
                                   value="${data.order.price}" 
                                   step="0.01" 
                                   min="0" 
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Recipient Phone Number</label>
                            <input type="text" 
                                   name="recipient_number" 
                                   value="${data.order.recipient_number || data.order.phone || ''}" 
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="pending" ${data.order.status == 'pending' ? 'selected' : ''}>Pending</option>
                            <option value="processing" ${data.order.status == 'processing' ? 'selected' : ''}>Processing</option>
                            <option value="completed" ${data.order.status == 'completed' ? 'selected' : ''}>Completed</option>
                            <option value="failed" ${data.order.status == 'failed' ? 'selected' : ''}>Failed</option>
                            <option value="cancelled" ${data.order.status == 'cancelled' ? 'selected' : ''}>Cancelled</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Transaction ID</label>
                        <input type="text" 
                               name="transaction_id" 
                               value="${data.order.transaction_id || ''}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                        <textarea name="notes" 
                                  rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">${data.order.notes || ''}</textarea>
                    </div>
                    
                    ${data.order.completed_at ? `
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Completed At</label>
                        <input type="datetime-local" 
                               name="completed_at" 
                               value="${formatDateForInput(data.order.completed_at)}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    ` : ''}
                </div>
            `;
            
            // Update form action
            document.getElementById('editOrderForm').action = `/admin/orders/${orderId}`;
        } else {
            document.getElementById('editFormContent').innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                    <p class="text-gray-700 mb-2">Failed to load order details</p>
                    <p class="text-gray-500">${data.message || 'Order not found'}</p>
                    <button onclick="closeModal('editOrderModal')" 
                            class="mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition">
                        Close
                    </button>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('editFormContent').innerHTML = `
            <div class="text-center py-8">
                <i class="fas fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                <p class="text-gray-700 mb-2">Error loading order</p>
                <p class="text-gray-500">Network error. Please check your connection.</p>
                <button onclick="closeModal('editOrderModal')" 
                        class="mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition">
                    Close
                </button>
            </div>
        `;
    });
}

function confirmDelete(orderId) {
    document.getElementById('deleteModal').style.display = 'flex';
    document.getElementById('overlay').classList.add('active');
    document.getElementById('deleteForm').action = `/admin/orders/${orderId}`;
    document.getElementById('deleteMessage').textContent = 
        `Are you sure you want to delete order #${orderId}? This action cannot be undone.`;
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    document.getElementById('overlay').classList.remove('active');
}

// Close modals when clicking overlay
document.getElementById('overlay').addEventListener('click', function() {
    closeModal('createOrderModal');
    closeModal('editOrderModal');
    closeModal('deleteModal');
});

// Close modals with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal('createOrderModal');
        closeModal('editOrderModal');
        closeModal('deleteModal');
    }
});

// Form submission handling
document.getElementById('createOrderForm')?.addEventListener('submit', function(e) {
    // Basic validation
    const size = this.querySelector('input[name="size"]');
    const price = this.querySelector('input[name="price"]');
    const phone = this.querySelector('input[name="recipient_number"]');
    const network = this.querySelector('select[name="network"]');
    
    if (!size.value || !price.value || !phone.value || !network.value) {
        e.preventDefault();
        alert('Please fill in all required fields');
        return;
    }
    
    // Add loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Creating...';
    submitBtn.disabled = true;
    
    // Re-enable after 5 seconds in case submission fails
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 5000);
});

document.getElementById('editOrderForm')?.addEventListener('submit', function(e) {
    // Add loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Updating...';
    submitBtn.disabled = true;
    
    // Re-enable after 5 seconds in case submission fails
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 5000);
});

// Search functionality with debounce
document.addEventListener('DOMContentLoaded', function() {
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Auto-submit on search (optional feature)
    const searchInputs = document.querySelectorAll('input[name="search_customer"], input[name="search_transaction"]');
    searchInputs.forEach(input => {
        input.addEventListener('input', debounce(function() {
            if (this.value.length >= 2 || this.value.length === 0) {
                this.form.submit();
            }
        }, 800));
    });
    
    // Add date validation
    const fromDate = document.querySelector('input[name="from_date"]');
    const toDate = document.querySelector('input[name="to_date"]');
    
    if (fromDate && toDate) {
        fromDate.addEventListener('change', function() {
            if (toDate.value && this.value > toDate.value) {
                alert('From date cannot be after To date');
                this.value = '';
            }
        });
        
        toDate.addEventListener('change', function() {
            if (fromDate.value && this.value < fromDate.value) {
                alert('To date cannot be before From date');
                this.value = '';
            }
        });
    }
    
    // Toast notification for success messages
    @if(session('success'))
    setTimeout(() => {
        showToast('{{ session('success') }}', 'success');
    }, 300);
    @endif
    
    @if(session('error'))
    setTimeout(() => {
        showToast('{{ session('error') }}', 'error');
    }, 300);
    @endif
});

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
    toast.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.classList.remove('translate-x-full');
        toast.classList.add('translate-x-0');
    }, 10);
    
    // Remove after 5 seconds
    setTimeout(() => {
        toast.classList.remove('translate-x-0');
        toast.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 5000);
}
</script>
@endsection
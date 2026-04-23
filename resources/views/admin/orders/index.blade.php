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
                    <p class="text-2xl font-bold text-gray-900">{{ $totalOrders }}</p>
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
                    <p class="text-2xl font-bold text-gray-900">{{ $pendingOrders }}</p>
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
                    <p class="text-2xl font-bold text-gray-900">{{ $completedOrders }}</p>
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
                    <p class="text-2xl font-bold text-gray-900">₵{{ number_format($totalRevenue, 2) }}</p>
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
                            <option value="Airteltigo" {{ request('network') == 'Airteltigo' ? 'selected' : '' }}>Airteltigo</option>
                            <option value="Telecel" {{ request('network') == 'Telecel' ? 'selected' : '' }}>Telecel</option>
                            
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
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort') == 'latest' ? 'selected' : '' }}>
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
                            <div class="font-medium">{{ $order->recipient_number ?? 'N/A' }}</div>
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
                        <td class="font-semibold">{{ $order->size }}</td>
                        <td class="font-bold text-primary">₵{{ number_format($order->price, 2) }}</td>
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
                            <!-- Populate with users from database -->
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
                            <option value="Airteltigo">Airteltigo</option>
                            <option value="Telecel">Telecel</option>
                            
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Data Size (GB)</label>
                        <input type="text" 
                               name="size" 
                               
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="e.g., 1.5GB, 3GB, 5GB">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price (₵)</label>
                        <input type="number" 
                               name="price" 
                               step="0.01"
                               min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="e.g., 5.99">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recipient Phone Number</label>
                    <input type="text" 
                           name="recipient_number" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="e.g., 0541234567">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Volume (Hubnet)</label>
                    <input type="text" 
                           name="volume" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="e.g., 1000">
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
                    <label class="block text-sm font-medium text-gray-700 mb-2">Transaction ID</label>
                    <input type="text" 
                           name="transaction_id" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="Optional transaction ID">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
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


@push('scripts')
<script>
    // Modal Functions
    function openCreateModal() {
        document.getElementById('createOrderModal').style.display = 'block';
        document.getElementById('overlay').classList.add('active');
    }
    
    function openEditModal(orderId) {
        document.getElementById('editOrderId').textContent = '#' + orderId;
        document.getElementById('editOrderModal').style.display = 'block';
        document.getElementById('overlay').classList.add('active');
        
        // Load order data via AJAX
        fetch(`/admin/orders/${orderId}/edit`)
            .then(response => response.json())
            .then(data => {
                console.log('Backend response:', data); // Add this line
                if (data.success) {
                    document.getElementById('editFormContent').innerHTML = `
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Customer</label>
                                    <select name="user_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                        <option value="">Select Customer</option>
                                        @foreach($users as $user)
                                        <option value="{{ $user->id }}" ${data.order.user_id == {{ $user->id }} ? 'selected' : ''}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Network</label>
                                    <select name="network" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                        <option value="MTN" ${data.order.network == 'MTN' ? 'selected' : ''}>MTN</option>
                                        <option value="Airtel" ${data.order.network == 'Airteltigo' ? 'selected' : ''}>AirtelTigo</option>
                                        <option value="Telecel" ${data.order.network == 'Telecel' ? 'selected' : ''}>Telecel</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Data Size (GB)</label>
                                    <input type="text" name="size" value="${data.order.size}"  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Price ($)</label>
                                    <input type="number" name="price" value="${data.order.price}" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Recipient Phone Number</label>
                                <input type="text" name="recipient_number" value="${data.order.recipient_number}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Volume</label>
                                <input type="text" name="volume" value="${data.order.volume}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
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
                                <input type="text" name="transaction_id" value="${data.order.transaction_id || ''}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                                <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">${data.order.notes || ''}</textarea>
                            </div>
                            
                            ${data.order.completed_at ? `
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Completed At</label>
                                <input type="datetime-local" name="completed_at" value="${data.order.completed_at}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent readonly-input" readonly>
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
                            <p class="text-gray-500">${data.message || 'Please try again'}</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                document.getElementById('editFormContent').innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                        <p class="text-gray-700 mb-2">Error loading order</p>
                        <p class="text-gray-500">Network error. Please check your connection.</p>
                    </div>
                `;
            });
    }
    
    function confirmDelete(orderId) {
        document.getElementById('deleteModal').style.display = 'block';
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
    
    // Search functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[name="search_customer"]');
        const searchTransaction = document.querySelector('input[name="search_transaction"]');
        
        // Debounce search function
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
        
        // Auto-submit form on search (optional)
        if (searchInput) {
            searchInput.addEventListener('input', debounce(function() {
                if (this.value.length >= 2 || this.value.length === 0) {
                    this.form.submit();
                }
            }, 500));
        }
        
        if (searchTransaction) {
            searchTransaction.addEventListener('input', debounce(function() {
                if (this.value.length >= 3 || this.value.length === 0) {
                    this.form.submit();
                }
            }, 500));
        }
    });
    
    // Form submission handling
    document.getElementById('createOrderForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        // Add loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Creating...';
        submitBtn.disabled = true;
        
        // Submit form
        this.submit();
    });
    
    document.getElementById('editOrderForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        // Add loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Updating...';
        submitBtn.disabled = true;
        
        // Submit form
        this.submit();
    });
</script>

<style>
    /* Additional custom styles for orders page */
    .modal-content {
        max-height: 85vh;
        overflow-y: auto;
    }
    
    /* Network badge colors */
    .badge-mtn { background-color: #FFD700; color: #000; }
    .badge-airteltigo { background-color: #FF0000; color: #fff; }
    .badge-telecel { background-color: rgb(255, 0, 8); color: #000; }
    
    
    /* Status badge colors */
    .badge-pending { background-color: #FEF3C7; color: #92400E; }
    .badge-processing { background-color: #DBEAFE; color: #1E40AF; }
    .badge-completed { background-color: #D1FAE5; color: #065F46; }
    .badge-failed { background-color: #FEE2E2; color: #991B1B; }
    .badge-cancelled { background-color: #F3F4F6; color: #374151; }
    
    /* Responsive table adjustments */
    @media (max-width: 768px) {
        .responsive-table th:nth-child(4),
        .responsive-table td:nth-child(4),
        .responsive-table th:nth-child(6),
        .responsive-table td:nth-child(6) {
            display: none;
        }
    }
    
    @media (max-width: 640px) {
        .responsive-table th:nth-child(2),
        .responsive-table td:nth-child(2),
        .responsive-table th:nth-child(7),
        .responsive-table td:nth-child(7) {
            display: none;
        }
    }
</style>
@endpush
@endsection
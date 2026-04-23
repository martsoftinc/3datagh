@extends('admin.layout')

@section('title', 'Topup Claims Management')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Topup Claims</h1>
            <p class="text-gray-600 mt-1">Manage and update topup claim status</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button id="openFilterBtn" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                <i class="fas fa-filter mr-2"></i>
                Filter Claims
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Claims -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Claims</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalClaims }}</p>
                </div>
                <div class="p-3 bg-blue-50 rounded-lg">
                    <i class="fas fa-list-alt text-blue-500 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-500">
                    <i class="fas fa-calendar-day text-green-500 mr-1"></i>
                    <span>{{ $todayClaims }} today</span>
                </div>
            </div>
        </div>

        <!-- Pending Claims -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Pending</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $pendingClaims }}</p>
                </div>
                <div class="p-3 bg-yellow-50 rounded-lg">
                    <i class="fas fa-clock text-yellow-500 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-500">
                    <span>Awaiting processing</span>
                </div>
            </div>
        </div>

        <!-- Completed Claims -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Completed</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $completedClaims }}</p>
                </div>
                <div class="p-3 bg-green-50 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-500">
                    <span>Successfully processed</span>
                </div>
            </div>
        </div>

        <!-- Cancelled Claims -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Cancelled</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $cancelledClaims }}</p>
                </div>
                <div class="p-3 bg-red-50 rounded-lg">
                    <i class="fas fa-times-circle text-red-500 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-500">
                    <span>{{ $weekClaims }} claims in last 7 days</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Filter Topup Claims</h2>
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
                
                <!-- Transaction ID -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Transaction ID</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-receipt text-gray-400"></i>
                        </div>
                        <input type="text" 
                               name="transaction_id" 
                               value="{{ request('transaction_id') }}"
                               placeholder="Search transaction ID"
                               class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                </div>
                
                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                
                <!-- Quick Status Filter Buttons -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quick Filter</label>
                    <div class="flex space-x-2">
                        <button type="button" onclick="setStatusFilter('pending')"
                                class="flex-1 px-3 py-2 bg-yellow-100 text-yellow-800 rounded-lg text-sm font-medium hover:bg-yellow-200">
                            Pending
                        </button>
                        <button type="button" onclick="setStatusFilter('completed')"
                                class="flex-1 px-3 py-2 bg-green-100 text-green-800 rounded-lg text-sm font-medium hover:bg-green-200">
                            Completed
                        </button>
                        <button type="button" onclick="setStatusFilter('cancelled')"
                                class="flex-1 px-3 py-2 bg-red-100 text-red-800 rounded-lg text-sm font-medium hover:bg-red-200">
                            Cancelled
                        </button>
                    </div>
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

    <!-- All Topup Claims Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">All Topup Claims</h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Showing {{ $allClaims->firstItem() ?? 0 }}-{{ $allClaims->lastItem() ?? 0 }} of {{ $allClaims->total() }} claims
                    </p>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="flex items-center space-x-3">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                            <input type="search" 
                                   id="searchClaims" 
                                   placeholder="Search in results..."
                                   class="pl-10 w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <span class="text-sm text-gray-500">
                            <i class="fas fa-filter text-primary mr-1"></i>
                            {{ request('status') ? ucfirst(request('status')) . ' claims' : 'All claims' }}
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
                        <th>Transaction ID</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th>Updated Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allClaims as $claim)
                    <tr data-claim-id="{{ $claim->id }}" data-user-id="{{ $claim->user_id }}">
                        <!-- ID -->
                        <td class="font-semibold">#{{ $claim->id }}</td>
                        
                        <!-- User -->
                        <td>
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($claim->user_name) }}&background=3b82f6&color=fff" 
                                     alt="{{ $claim->user_name }}" class="w-8 h-8 rounded-full">
                                <div class="ml-3">
                                    <div class="font-medium">{{ $claim->user_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $claim->user_email }}</div>
                                    @if($claim->user_phone)
                                    <div class="text-xs text-gray-500">{{ $claim->user_phone }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        
                        <!-- Transaction ID -->
                        <td>
                            <div class="font-mono text-sm bg-gray-50 px-2 py-1 rounded">
                                {{ $claim->transaction_id }}
                            </div>
                        </td>
                        
                        <!-- Status -->
                        <td>
                            @php
                                $statusConfig = [
                                    'pending' => ['color' => 'bg-yellow-100 text-yellow-800', 'icon' => 'fa-clock', 'label' => 'Pending'],
                                    'completed' => ['color' => 'bg-green-100 text-green-800', 'icon' => 'fa-check-circle', 'label' => 'Completed'],
                                    'cancelled' => ['color' => 'bg-red-100 text-red-800', 'icon' => 'fa-times-circle', 'label' => 'Cancelled']
                                ];
                                $config = $statusConfig[$claim->status] ?? $statusConfig['pending'];
                            @endphp
                            <span id="status-badge-{{ $claim->id }}" 
                                  class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $config['color'] }}">
                                <i class="fas {{ $config['icon'] }} mr-1"></i>
                                {{ $config['label'] }}
                            </span>
                        </td>
                        
                        <!-- Created Date -->
                        <td>
                            <div class="flex flex-col">
                                <span class="text-sm">{{ \Carbon\Carbon::parse($claim->created_at)->format('M d, Y') }}</span>
                                <small class="text-gray-500 text-xs">
                                    {{ \Carbon\Carbon::parse($claim->created_at)->format('h:i A') }}
                                </small>
                            </div>
                        </td>
                        
                        <!-- Updated Date -->
                        <td>
                            @if($claim->updated_at)
                            <div class="flex flex-col">
                                <span class="text-sm">{{ \Carbon\Carbon::parse($claim->updated_at)->format('M d, Y') }}</span>
                                <small class="text-gray-500 text-xs">
                                    {{ \Carbon\Carbon::parse($claim->updated_at)->format('h:i A') }}
                                </small>
                            </div>
                            @else
                            <span class="text-gray-400">Not updated</span>
                            @endif
                        </td>
                        
                        <!-- Actions -->
                        <td>
                            <div class="flex items-center space-x-2">
                                <!-- Status Update Dropdown -->
                                <div class="relative">
                                    <button id="status-dropdown-btn-{{ $claim->id }}"
                                            class="inline-flex items-center px-3 py-1 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                        <i class="fas fa-edit mr-1"></i>
                                        Update Status
                                        <i class="fas fa-chevron-down ml-1"></i>
                                    </button>
                                    
                                    <!-- Dropdown Menu -->
                                    <div id="status-dropdown-{{ $claim->id }}" 
                                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-10 hidden">
                                        <div class="py-1">
                                            <button onclick="updateStatus({{ $claim->id }}, 'pending')"
                                                    class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-yellow-50 hover:text-yellow-700 flex items-center">
                                                <i class="fas fa-clock mr-2 text-yellow-500"></i>
                                                Mark as Pending
                                            </button>
                                            <button onclick="updateStatus({{ $claim->id }}, 'completed')"
                                                    class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 flex items-center">
                                                <i class="fas fa-check-circle mr-2 text-green-500"></i>
                                                Mark as Completed
                                            </button>
                                            <button onclick="updateStatus({{ $claim->id }}, 'cancelled')"
                                                    class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-700 flex items-center">
                                                <i class="fas fa-times-circle mr-2 text-red-500"></i>
                                                Mark as Cancelled
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- View Details Button -->
                                <button onclick="viewClaimDetails({{ $claim->id }})"
                                        class="inline-flex items-center px-3 py-1 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                    <i class="fas fa-eye mr-1"></i>
                                    View
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-700 mb-2">No topup claims found</h3>
                                <p class="text-gray-500">
                                    @if(request('status') || request('user_search') || request('transaction_id'))
                                    No claims match your filters
                                    @else
                                    No topup claims have been submitted yet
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
        @if($allClaims->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $allClaims->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Status Update Modal -->
<div id="statusUpdateModal" class="modal">
    <div class="modal-content max-w-md">
        <div class="text-center p-6">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 mb-4">
                <i class="fas fa-sync-alt text-blue-600 text-xl"></i>
            </div>
            
            <h3 class="text-lg font-medium text-gray-900 mb-2" id="modalTitle">Update Status</h3>
            <p class="text-gray-500 mb-6" id="modalMessage">
                Are you sure you want to update the status of this claim?
            </p>
            
            <div class="flex justify-center space-x-4">
                <button type="button" 
                        onclick="closeStatusModal()"
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="button" 
                        onclick="confirmStatusUpdate()"
                        id="confirmStatusBtn"
                        class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition">
                    Update Status
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Claim Details Modal -->
<div id="claimDetailsModal" class="modal">
    <div class="modal-content max-w-2xl">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Claim Details</h2>
            <button onclick="closeDetailsModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        
        <div id="claimDetailsContent" class="space-y-4">
            <!-- Details will be loaded here via AJAX -->
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const overlay = document.getElementById('overlay');
    const searchInput = document.getElementById('searchClaims');
    const filterForm = document.getElementById('filterForm');
    const statusSelect = document.querySelector('select[name="status"]');
    
    // Status update variables
    let currentClaimId = null;
    let newStatus = null;
    
    // Search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr[data-claim-id]');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
    
    // Status dropdown toggle
    document.querySelectorAll('[id^="status-dropdown-btn-"]').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const claimId = this.id.replace('status-dropdown-btn-', '');
            const dropdown = document.getElementById(`status-dropdown-${claimId}`);
            
            // Close all other dropdowns
            document.querySelectorAll('[id^="status-dropdown-"]').forEach(d => {
                if (d.id !== `status-dropdown-${claimId}`) {
                    d.classList.add('hidden');
                }
            });
            
            // Toggle current dropdown
            dropdown.classList.toggle('hidden');
        });
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('[id^="status-dropdown-"]').forEach(dropdown => {
            dropdown.classList.add('hidden');
        });
    });
    
    // Prevent dropdown close when clicking inside
    document.querySelectorAll('[id^="status-dropdown-"]').forEach(dropdown => {
        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
    
    // Quick status filter buttons
    window.setStatusFilter = function(status) {
        if (statusSelect) {
            statusSelect.value = status;
            filterForm.submit();
        }
    };
    
    // Update status function
    window.updateStatus = function(claimId, status) {
        currentClaimId = claimId;
        newStatus = status;
        
        // Update modal content based on status
        const statusLabels = {
            'pending': 'Pending',
            'completed': 'Completed',
            'cancelled': 'Cancelled'
        };
        
        const statusColors = {
            'pending': 'yellow',
            'completed': 'green',
            'cancelled': 'red'
        };
        
        document.getElementById('modalTitle').textContent = `Mark as ${statusLabels[status]}`;
        document.getElementById('modalMessage').innerHTML = `
            Are you sure you want to mark claim #${claimId} as <span class="font-semibold text-${statusColors[status]}-600">${statusLabels[status]}</span>?
        `;
        
        document.getElementById('confirmStatusBtn').innerHTML = `
            <i class="fas fa-${status === 'pending' ? 'clock' : status === 'completed' ? 'check-circle' : 'times-circle'} mr-2"></i>
            Mark as ${statusLabels[status]}
        `;
        
        openModal('statusUpdateModal');
        
        // Close dropdown
        const dropdown = document.getElementById(`status-dropdown-${claimId}`);
        if (dropdown) {
            dropdown.classList.add('hidden');
        }
    };
    
    // Confirm status update
    window.confirmStatusUpdate = async function() {
        if (!currentClaimId || !newStatus) return;
        
        const confirmBtn = document.getElementById('confirmStatusBtn');
        const originalText = confirmBtn.innerHTML;
        
        try {
            // Show loading
            confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Updating...';
            confirmBtn.disabled = true;
            
            const response = await fetch(`/admin/topup-claims/${currentClaimId}/update-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    status: newStatus
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Update the status badge
                const statusBadge = document.getElementById(`status-badge-${currentClaimId}`);
                if (statusBadge) {
                    const statusConfig = {
                        'pending': {color: 'bg-yellow-100 text-yellow-800', icon: 'fa-clock', label: 'Pending'},
                        'completed': {color: 'bg-green-100 text-green-800', icon: 'fa-check-circle', label: 'Completed'},
                        'cancelled': {color: 'bg-red-100 text-red-800', icon: 'fa-times-circle', label: 'Cancelled'}
                    };
                    
                    const config = statusConfig[newStatus];
                    statusBadge.className = `inline-flex items-center px-3 py-1 rounded-full text-xs font-medium ${config.color}`;
                    statusBadge.innerHTML = `<i class="fas ${config.icon} mr-1"></i>${config.label}`;
                }
                
                // Update the updated date
                const row = document.querySelector(`tr[data-claim-id="${currentClaimId}"]`);
                if (row) {
                    const updatedDateCell = row.querySelector('td:nth-child(6)');
                    if (updatedDateCell) {
                        const now = new Date();
                        updatedDateCell.innerHTML = `
                            <div class="flex flex-col">
                                <span class="text-sm">${now.toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})}</span>
                                <small class="text-gray-500 text-xs">
                                    ${now.toLocaleTimeString('en-US', {hour: 'numeric', minute: '2-digit', hour12: true})}
                                </small>
                            </div>
                        `;
                    }
                }
                
                // Show success message
                alert('Status updated successfully!');
                closeStatusModal();
            } else {
                alert('Failed to update status: ' + data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to update status. Please try again.');
        } finally {
            // Reset button
            confirmBtn.innerHTML = originalText;
            confirmBtn.disabled = false;
        }
    };
    
    // View claim details
    window.viewClaimDetails = async function(claimId) {
        try {
            const response = await fetch(`/admin/topup-claims/${claimId}/details`);
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('claimDetailsContent').innerHTML = `
                    <div class="space-y-6">
                        <!-- Claim Info -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-medium text-gray-900 mb-2">Claim Information</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm text-gray-500">Claim ID</label>
                                    <p class="font-semibold">#${data.claim.id}</p>
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-500">Transaction ID</label>
                                    <p class="font-mono font-semibold">${data.claim.transaction_id}</p>
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-500">Status</label>
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium 
                                        ${data.claim.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                          data.claim.status === 'completed' ? 'bg-green-100 text-green-800' : 
                                          'bg-red-100 text-red-800'}">
                                        ${data.claim.status.charAt(0).toUpperCase() + data.claim.status.slice(1)}
                                    </span>
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-500">Created Date</label>
                                    <p>${new Date(data.claim.created_at).toLocaleString()}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- User Info -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-medium text-gray-900 mb-2">User Information</h3>
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(data.claim.user_name)}&background=3b82f6&color=fff" 
                                     alt="${data.claim.user_name}" class="w-12 h-12 rounded-full">
                                <div class="ml-4">
                                    <div class="font-medium">${data.claim.user_name}</div>
                                    <div class="text-sm text-gray-500">${data.claim.user_email}</div>
                                    ${data.claim.user_phone ? `<div class="text-sm text-gray-500">${data.claim.user_phone}</div>` : ''}
                                </div>
                            </div>
                        </div>
                        
                        <!-- Status History -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-medium text-gray-900 mb-2">Status History</h3>
                            <div class="space-y-2">
                                <div class="flex items-center text-sm">
                                    <div class="w-24 text-gray-500">Created:</div>
                                    <div>${new Date(data.claim.created_at).toLocaleString()}</div>
                                </div>
                                ${data.claim.updated_at ? `
                                <div class="flex items-center text-sm">
                                    <div class="w-24 text-gray-500">Last Updated:</div>
                                    <div>${new Date(data.claim.updated_at).toLocaleString()}</div>
                                </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                `;
                
                openModal('claimDetailsModal');
            } else {
                alert('Failed to load claim details');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to load claim details');
        }
    };
    
    // Modal functions
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'block';
            if (overlay) overlay.classList.add('active');
        }
    }
    
    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
            if (overlay) overlay.classList.remove('active');
        }
    }
    
    window.closeStatusModal = () => closeModal('statusUpdateModal');
    window.closeDetailsModal = () => closeModal('claimDetailsModal');
    
    // Close modals with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal('statusUpdateModal');
            closeModal('claimDetailsModal');
        }
    });
    
    // Auto-submit form when filters change (optional)
    const autoSubmitFilters = document.querySelectorAll('select[name], input[name="start_date"], input[name="end_date"]');
    autoSubmitFilters.forEach(element => {
        element.addEventListener('change', function() {
            setTimeout(() => {
                filterForm.submit();
            }, 500);
        });
    });
});
</script>
@endsection
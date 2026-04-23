<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#1e40af',
                        accent: '#10b981',
                        dark: '#1f2937',
                        light: '#f9fafb'
                    }
                }
            }
        }
    </script>

    <style>
        /* === ALL YOUR ORIGINAL CUSTOM CSS === */
        .sidebar {
            transition: all 0.3s ease;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                position: absolute;
                z-index: 50;
                height: 100vh;
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background-color: rgba(0,0,0,0.5);
                z-index: 40;
            }
            .overlay.active {
                display: block;
            }
        }
        .stat-card {
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .responsive-table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 0 0 0.75rem 0.75rem;
        }
        .responsive-table {
            min-width: 100%;
            border-collapse: collapse;
        }
        .responsive-table th,
        .responsive-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        .responsive-table th {
            background-color: #f9fafb;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6b7280;
        }
        .responsive-table td {
            font-size: 0.875rem;
            color: #374151;
        }
        .responsive-table tbody tr:hover {
            background-color: #f9fafb;
        }
        @media (max-width: 640px) {
            .responsive-table th,
            .responsive-table td {
                padding: 0.5rem 0.25rem;
                font-size: 0.75rem;
            }
            .responsive-table .avatar { display: none; }
            .responsive-table .action-text { display: none; }
            .responsive-table th:nth-child(3),
            .responsive-table td:nth-child(3),
            .responsive-table th:nth-child(5),
            .responsive-table td:nth-child(5) { display: none; }
        }
        @media (min-width: 641px) and (max-width: 1024px) {
            .responsive-table th:nth-child(8),
            .responsive-table td:nth-child(8) { display: none; }
        }
        @media (max-width: 480px) {
            .responsive-table th,
            .responsive-table td {
                padding: 0.375rem 0.125rem;
                font-size: 0.7rem;
            }
            .responsive-table .status-badge {
                font-size: 0.65rem;
                padding: 0.125rem 0.375rem;
            }
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1050;
            left: 0; top: 0;
            width: 100%; height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: none;
            border-radius: 0.5rem;
            width: 95%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }
        @media (max-width: 640px) {
            .modal-content {
                margin: 2% auto;
                padding: 15px;
                width: 98%;
            }
        }
        .status-badge { white-space: nowrap; }
        .readonly-input { background-color: #f9fafb; color: #6b7280; }
       
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 bg-dark text-white p-6">
            <div class="flex items-center mb-10">
                <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center mr-3">
                    <i class="fas fa-chart-line text-white"></i>
                </div>
                <h1 class="text-xl font-bold">Admin Panel</h1>
            </div>

            <nav class="space-y-2">
                    <a href="{{ route('home') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('data-packages.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                    <i class="fas fa-signal mr-3"></i>
                    <span>Data Packages</span>
                </a>
                    <a href="/users" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                        <i class="fas fa-users mr-3"></i>
                        <span>Users</span>
                    </a>
                    <a href="/admin/orders" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                        <i class="fas fa-shopping-cart mr-3"></i>
                        <span>Orders</span>
                    </a><!--
                    <a href="{{ route('admin.topup-claims') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                        <i class="fas fa-credit-card mr-3"></i>
                        <span>Topup Claims</span>
                    </a> -->
                    <a href="/admin/transactions" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                        <i class="fas fa-exchange-alt mr-3"></i>
                        <span>Transactions</span>
                    </a> <!-- 
                    <a href="" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                        <i class="fas fa-cog mr-3"></i>
                        <span>Settings</span>
                    </a> -->

                    <!-- Logout remains unchanged -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center p-3 rounded-lg hover:bg-gray-800 transition mt-20">
                            <i class="fas fa-sign-out-alt mr-3"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </nav>

            <div class="mt-20 pt-6 border-t border-gray-700">
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name ?? 'Admin' }}&background=3b82f6&color=fff" alt="Admin" class="w-10 h-10 rounded-full">
                    <div class="ml-3">
                        <p class="font-medium">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-sm text-gray-400">{{ auth()->user()->role ?? 'Administrator' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <div class="flex items-center mb-4 md:mb-0">
                            <button id="menu-toggle" class="md:hidden mr-4 text-gray-600 hover:text-gray-900">
                                <i class="fas fa-bars text-xl"></i>
                            </button>
                            <div>
                                <h1 class="text-xl font-semibold text-gray-800">Welcome back, <span class="text-primary">{{ auth()->user()->name ?? 'Admin' }}</span></h1>
                                
                            </div>
                        </div>

                        <div class="flex items-center space-x-4">
                            <div class="relative">
                                <!-- <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input type="search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Search orders, users, transactions...">
                                -->
                            </div>
                            <!--
                            <button class="relative p-2 text-gray-600 hover:text-primary rounded-full hover:bg-gray-100">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500"></span>
                            </button>-->

                            <div class="flex items-center space-x-3 border-l border-gray-200 pl-4">
                                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name ?? 'Admin' }}&background=3b82f6&color=fff&bold=true" alt="Admin" class="w-9 h-9 rounded-full">
                                <div class="hidden md:block">
                                    <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name ?? 'Admin User' }}</p>
                                    <p class="text-xs text-gray-500">{{ auth()->user()->role ?? 'Administrator' }}</p>
                                </div>
                                <button class="text-gray-500 hover:text-gray-700">
                                   <!-- <i class="fas fa-chevron-down"></i> -->
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

           <div id="overlay" class="overlay"></div>

            <!-- Page Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        /* === ALL YOUR ORIGINAL JAVASCRIPT === */
        // Mobile menu, modals, edit buttons, delete, search, etc.
        // Paste the entire <script> block from your original file here
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const currentPath = window.location.pathname; // e.g., "/", "/data-packages", "/data-packages/create"
        let cleanPath = currentPath.replace(/\/+$/, ''); // Remove trailing slash
        if (cleanPath === '') cleanPath = '/'; // Ensure root is "/"

        // Select all navigable sidebar links (exclude logout)
        const menuLinks = document.querySelectorAll('.sidebar nav a[href]:not([onclick])');

        let bestMatch = null;
        let bestLength = 0;

        menuLinks.forEach(link => {
            let href = link.getAttribute('href');
            if (!href || href === '#' || href === '') return;

            // Normalize href
            href = href.replace(/\/+$/, '');
            if (href === '') href = '/';

            // Special handling for root paths
            if (href === '/' || href === '/home' || href === '/dashboard') {
                href = '/'; // Treat all dashboard variations as root
            }

            // Deactivate all first
            link.classList.remove('bg-primary', 'text-white');
            link.classList.add('hover:bg-gray-800');

            // Find the longest matching prefix (most specific match wins)
            if (cleanPath === href || cleanPath.startsWith(href + '/')) {
                const matchLength = href.length;
                if (matchLength > bestLength) {
                    bestLength = matchLength;
                    bestMatch = link;
                }
            }
        });

        // Activate only the best (most specific) match
        if (bestMatch) {
            bestMatch.classList.add('bg-primary', 'text-white');
            bestMatch.classList.remove('hover:bg-gray-800');
        }

        // Special case: if on root, force Dashboard active
        if (cleanPath === '/' && !bestMatch) {
            menuLinks.forEach(link => {
                let href = link.getAttribute('href') || '';
                if (href === '/' || href.includes('home') || href.includes('dashboard')) {
                    link.classList.add('bg-primary', 'text-white');
                    link.classList.remove('hover:bg-gray-800');
                }
            });
        }
    });
</script>

<script>
// Modal Functions (Make sure these are in global scope)
window.openCreateModal = function() {
    document.getElementById('createOrderModal').style.display = 'block';
    document.getElementById('overlay').classList.add('active');
}

window.openEditModal = function(orderId) {
    document.getElementById('editOrderId').textContent = '#' + orderId;
    document.getElementById('editOrderModal').style.display = 'block';
    document.getElementById('overlay').classList.add('active');
    
    // Load order data via AJAX
    fetch(`/admin/orders/${orderId}/edit`)
        .then(response => response.json())
        .then(data => {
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
                                    <option value="Airtel" ${data.order.network == 'Airtel' ? 'selected' : ''}>Airtel</option>
                                    <option value="Airtel iShare" ${data.order.network == 'Airtel iShare' ? 'selected' : ''}>Airtel iShare</option>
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

window.confirmDelete = function(orderId) {
    document.getElementById('deleteModal').style.display = 'block';
    document.getElementById('overlay').classList.add('active');
    document.getElementById('deleteForm').action = `/admin/orders/${orderId}`;
    document.getElementById('deleteMessage').textContent = 
        `Are you sure you want to delete order #${orderId}? This action cannot be undone.`;
}

window.closeModal = function(modalId) {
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

// Mobile menu toggle
document.getElementById('menu-toggle').addEventListener('click', function() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('overlay');
    
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
});

// Close sidebar when clicking overlay
document.getElementById('overlay').addEventListener('click', function() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.remove('active');
    this.classList.remove('active');
});

// Close sidebar when clicking on a menu link (on mobile)
if (window.innerWidth <= 768) {
    document.querySelectorAll('.sidebar nav a').forEach(link => {
        link.addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('overlay');
            
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    });
}
</script>
</body>
</html>
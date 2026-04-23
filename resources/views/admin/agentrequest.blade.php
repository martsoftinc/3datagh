<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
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
            .responsive-table .avatar {
                display: none;
            }
            .responsive-table .action-text {
                display: none;
            }
            .responsive-table th:nth-child(3),
            .responsive-table td:nth-child(3),
            .responsive-table th:nth-child(5),
            .responsive-table td:nth-child(5) {
                display: none;
            }
        }
        @media (min-width: 641px) and (max-width: 1024px) {
            .responsive-table th:nth-child(8),
            .responsive-table td:nth-child(8) {
                display: none;
            }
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
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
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
        .status-badge {
            white-space: nowrap;
        }
        .readonly-input {
            background-color: #f9fafb;
            color: #6b7280;
        }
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
                <a href="/admin" class="flex items-center p-3 rounded-lg bg-primary text-white">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    <span>Dashboard</span>
                </a>
                <a href="/users" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                    <i class="fas fa-users mr-3"></i>
                    <span>Users</span>
                </a>
                <a href="/orders" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                    <i class="fas fa-shopping-cart mr-3"></i>
                    <span>Orders</span>
                </a>
                <a href="/transactions" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                    <i class="fas fa-exchange-alt mr-3"></i>
                    <span>Transactions</span>
                </a>
                 <a href="/settings" class="flex items-center p-3 rounded-lg bg-primary text-white">
                    <i class="fas fa-cog mr-3"></i>
                    <span>Settings</span>
                </a>
                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition mt-20">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    <span>Logout</span>
                </a>
            </nav>
            
            <div class="mt-20 pt-6 border-t border-gray-700">
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Admin+User&background=3b82f6&color=fff" 
                         alt="Admin User" class="w-10 h-10 rounded-full">
                    <div class="ml-3">
                        <p class="font-medium">Admin User</p>
                        <p class="text-sm text-gray-400">Administrator</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main content area -->
        <div class="flex-1 flex flex-col">
            <!-- Top Navigation Bar -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <!-- Welcome & User Info (Left) -->
                        <div class="flex items-center mb-4 md:mb-0">
                            <!-- Mobile menu button -->
                            <button id="menu-toggle" class="md:hidden mr-4 text-gray-600 hover:text-gray-900">
                                <i class="fas fa-bars text-xl"></i>
                            </button>
                            <div>
                                <h1 class="text-xl font-semibold text-gray-800">Welcome back, <span class="text-primary">Admin</span></h1>
                                <p class="text-gray-600 text-sm">Here's what's happening with your store today.</p>
                            </div>
                        </div>
                        
                        <!-- Search & Notifications (Right) -->
                        <div class="flex items-center space-x-4">
                            <!-- Search Bar -->
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input 
                                    type="search" 
                                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" 
                                    placeholder="Search orders, users, transactions..."
                                >
                            </div>
                            
                            <!-- Notification Bell -->
                            <button class="relative p-2 text-gray-600 hover:text-primary rounded-full hover:bg-gray-100">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500"></span>
                            </button>
                            
                            <!-- User Avatar -->
                            <div class="flex items-center space-x-3 border-l border-gray-200 pl-4">
                                <img src="https://ui-avatars.com/api/?name=Admin+User&background=3b82f6&color=fff&bold=true" 
                                     alt="Admin User" 
                                     class="w-9 h-9 rounded-full">
                                <div class="hidden md:block">
                                    <p class="text-sm font-medium text-gray-800">Admin User</p>
                                    <p class="text-xs text-gray-500">Administrator</p>
                                </div>
                                <button class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Overlay for mobile sidebar -->
            <div id="overlay" class="overlay"></div>
            
            <!-- Create Manual Order Modal -->
            <div id="createOrderModal" class="modal">
                <div class="modal-content">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-800">Create Manual Order</h2>
                        <button id="closeCreateModal" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
                    </div>
                    <form id="createOrderForm">
                        <div class="mb-4">
                            <label for="createCustomerName" class="block text-sm font-medium text-gray-700 mb-2">Customer Name</label>
                            <input type="text" id="createCustomerName" name="customerName" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-4">
                            <label for="createPhoneNumber" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                            <input type="tel" id="createPhoneNumber" name="phoneNumber" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-4">
                            <label for="createAmount" class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                            <input type="number" id="createAmount" name="amount" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-4">
                            <label for="createDataGig" class="block text-sm font-medium text-gray-700 mb-2">Data (GIG)</label>
                            <input type="number" id="createDataGig" name="dataGig" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-6">
                            <label for="createStatus" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="createStatus" name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                                <option value="">Select Status</option>
                                <option value="Pending">Pending</option>
                                <option value="Completed">Completed</option>
                                <option value="Failed">Failed</option>
                            </select>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" id="cancelCreate" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Cancel</button>
                            <button type="submit" class="bg-primary hover:bg-secondary text-white font-semibold px-4 py-2 rounded-lg">Create Order</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Order Modal -->
            <div id="editOrderModal" class="modal">
                <div class="modal-content">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-800">Edit Order</h2>
                        <button id="closeEditModal" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
                    </div>
                    <form id="editOrderForm">
                        <div class="mb-4">
                            <label for="editTransactionId" class="block text-sm font-medium text-gray-700 mb-2">Transaction ID</label>
                            <input type="text" id="editTransactionId" name="transactionId" readonly class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary readonly-input">
                        </div>
                        <div class="mb-4">
                            <label for="editCustomerName" class="block text-sm font-medium text-gray-700 mb-2">Customer Name</label>
                            <input type="text" id="editCustomerName" name="customerName" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-4">
                            <label for="editPhoneNumber" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                            <input type="tel" id="editPhoneNumber" name="phoneNumber" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-4">
                            <label for="editAmount" class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                            <input type="number" id="editAmount" name="amount" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-4">
                            <label for="editDataGig" class="block text-sm font-medium text-gray-700 mb-2">Data (GIG)</label>
                            <input type="number" id="editDataGig" name="dataGig" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-6">
                            <label for="editStatus" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="editStatus" name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                                <option value="Pending">Pending</option>
                                <option value="Completed">Completed</option>
                                <option value="Failed">Failed</option>
                            </select>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" id="cancelEdit" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Cancel</button>
                            <button type="submit" class="bg-primary hover:bg-secondary text-white font-semibold px-4 py-2 rounded-lg">Update Order</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Main Dashboard Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <!-- Create Manual Order Button -->
                <div class="mb-8">
                    <button id="createOrderBtn" class="bg-primary hover:bg-secondary text-white font-semibold py-3 px-6 rounded-lg shadow-md transition flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Create Manual Order
                    </button>
                </div>
                
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <!-- Today's Orders -->
                    <div class="stat-card bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-500 text-sm">Today's Orders</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2">1,248</p>
                               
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
                                <p class="text-3xl font-bold text-gray-800 mt-2">56</p>
                                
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
                                <p class="text-3xl font-bold text-gray-800 mt-2">8,742</p>
                                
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
                                <p class="text-3xl font-bold text-gray-800 mt-2">7,389</p>
                                
                            </div>
                            <div class="bg-purple-100 p-3 rounded-lg">
                                <i class="fas fa-chart-bar text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Transactions Table -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                            <div class="mb-3 sm:mb-0">
                                <h2 class="text-xl font-semibold text-gray-800">Recent Transactions</h2>
                                <p class="text-gray-600 text-sm">Latest transactions from your store</p>
                            </div>
                            <div class="flex space-x-2">
                                <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 flex items-center">
                                    <i class="fas fa-filter mr-1"></i> Filter
                                </button>
                                <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 flex items-center">
                                    <i class="fas fa-download mr-1"></i> Export
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Responsive Table Container -->
                    <div class="responsive-table-wrapper">
                        <table class="responsive-table">
                            <thead>
                                <tr>
                                    <th>Transaction ID</th>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Data (GIG)</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#TX-78901</td>
                                    <td>
                                        <div class="flex items-center">
                                            <img src="https://ui-avatars.com/api/?name=John+Smith&background=10b981&color=fff" 
                                                 alt="John Smith" 
                                                 class="w-6 h-6 rounded-full mr-2 avatar">
                                            <span>John Smith</span>
                                        </div>
                                    </td>
                                    <td>+1-234-567-8901</td>
                                    <td>May 15, 2023</td>
                                    <td class="font-semibold">GHS 245.99</td>
                                    <td>5.0 GB</td>
                                    <td>
                                        <span class="status-badge px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Completed
                                        </span>
                                    </td>
                                    <td class="space-x-2">
                                        <button class="edit-btn text-blue-600 hover:text-blue-800 text-sm" 
                                                data-id="#TX-78901" 
                                                data-name="John Smith" 
                                                data-phone="+1-234-567-8901" 
                                                data-amount="245.99" 
                                                data-gig="5.0" 
                                                data-status="Completed">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="delete-btn text-red-600 hover:text-red-800 text-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#TX-78900</td>
                                    <td>
                                        <div class="flex items-center">
                                            <img src="https://ui-avatars.com/api/?name=Emma+Johnson&background=8b5cf6&color=fff" 
                                                 alt="Emma Johnson" 
                                                 class="w-6 h-6 rounded-full mr-2 avatar">
                                            <span>Emma Johnson</span>
                                        </div>
                                    </td>
                                    <td>+1-234-567-8902</td>
                                    <td>May 14, 2023</td>
                                    <td class="font-semibold">GHS 129.50</td>
                                    <td>3.2 GB</td>
                                    <td>
                                        <span class="status-badge px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Completed
                                        </span>
                                    </td>
                                    <td class="space-x-2">
                                        <button class="edit-btn text-blue-600 hover:text-blue-800 text-sm" 
                                                data-id="#TX-78900" 
                                                data-name="Emma Johnson" 
                                                data-phone="+1-234-567-8902" 
                                                data-amount="129.50" 
                                                data-gig="3.2" 
                                                data-status="Completed">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="delete-btn text-red-600 hover:text-red-800 text-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#TX-78899</td>
                                    <td>
                                        <div class="flex items-center">
                                            <img src="https://ui-avatars.com/api/?name=Michael+Brown&background=f59e0b&color=fff" 
                                                 alt="Michael Brown" 
                                                 class="w-6 h-6 rounded-full mr-2 avatar">
                                            <span>Michael Brown</span>
                                        </div>
                                    </td>
                                    <td>+1-234-567-8903</td>
                                    <td>May 13, 2023</td>
                                    <td class="font-semibold">GHS 89.99</td>
                                    <td>1.5 GB</td>
                                    <td>
                                        <span class="status-badge px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-1"></i> Pending
                                        </span>
                                    </td>
                                    <td class="space-x-2">
                                        <button class="edit-btn text-blue-600 hover:text-blue-800 text-sm" 
                                                data-id="#TX-78899" 
                                                data-name="Michael Brown" 
                                                data-phone="+1-234-567-8903" 
                                                data-amount="89.99" 
                                                data-gig="1.5" 
                                                data-status="Pending">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="delete-btn text-red-600 hover:text-red-800 text-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#TX-78898</td>
                                    <td>
                                        <div class="flex items-center">
                                            <img src="https://ui-avatars.com/api/?name=Sarah+Davis&background=ef4444&color=fff" 
                                                 alt="Sarah Davis" 
                                                 class="w-6 h-6 rounded-full mr-2 avatar">
                                            <span>Sarah Davis</span>
                                        </div>
                                    </td>
                                    <td>+1-234-567-8904</td>
                                    <td>May 12, 2023</td>
                                    <td class="font-semibold">GHS 320.00</td>
                                    <td>10.0 GB</td>
                                    <td>
                                        <span class="status-badge px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Completed
                                        </span>
                                    </td>
                                    <td class="space-x-2">
                                        <button class="edit-btn text-blue-600 hover:text-blue-800 text-sm" 
                                                data-id="#TX-78898" 
                                                data-name="Sarah Davis" 
                                                data-phone="+1-234-567-8904" 
                                                data-amount="320.00" 
                                                data-gig="10.0" 
                                                data-status="Completed">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="delete-btn text-red-600 hover:text-red-800 text-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#TX-78897</td>
                                    <td>
                                        <div class="flex items-center">
                                            <img src="https://ui-avatars.com/api/?name=Robert+Wilson&background=6b7280&color=fff" 
                                                 alt="Robert Wilson" 
                                                 class="w-6 h-6 rounded-full mr-2 avatar">
                                            <span>Robert Wilson</span>
                                        </div>
                                    </td>
                                    <td>+1-234-567-8905</td>
                                    <td>May 11, 2023</td>
                                    <td class="font-semibold">GHS 65.50</td>
                                    <td>2.0 GB</td>
                                    <td>
                                        <span class="status-badge px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i> Failed
                                        </span>
                                    </td>
                                    <td class="space-x-2">
                                        <button class="edit-btn text-blue-600 hover:text-blue-800 text-sm" 
                                                data-id="#TX-78897" 
                                                data-name="Robert Wilson" 
                                                data-phone="+1-234-567-8905" 
                                                data-amount="65.50" 
                                                data-gig="2.0" 
                                                data-status="Failed">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="delete-btn text-red-600 hover:text-red-800 text-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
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
                    </div>
                </div>
                
                <!-- Footer note -->
                <div class="mt-8 text-center text-gray-500 text-sm">
                    <p>Dashboard updated just now • <span class="text-primary">Last sync: Today at 10:30 AM</span></p>
                </div>
            </main>
        </div>
    </div>
    
    <script>
        // Mobile menu toggle
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('overlay');
        
        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });
        
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
        
        // Create Modal functionality
        const createOrderBtn = document.getElementById('createOrderBtn');
        const createModal = document.getElementById('createOrderModal');
        const closeCreateModal = document.getElementById('closeCreateModal');
        const cancelCreate = document.getElementById('cancelCreate');
        const createOrderForm = document.getElementById('createOrderForm');
        
        createOrderBtn.addEventListener('click', () => {
            createModal.style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent background scroll
        });
        
        closeCreateModal.addEventListener('click', () => {
            createModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            createOrderForm.reset();
        });
        
        cancelCreate.addEventListener('click', () => {
            createModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            createOrderForm.reset();
        });
        
        createOrderForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(createOrderForm);
            const data = Object.fromEntries(formData.entries());
            alert('Order created successfully: ' + JSON.stringify(data, null, 2));
            createModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            createOrderForm.reset();
        });
        
        // Close create modal when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === createModal) {
                createModal.style.display = 'none';
                document.body.style.overflow = 'auto';
                createOrderForm.reset();
            }
        });
        
        // Edit Modal functionality
        const editModal = document.getElementById('editOrderModal');
        const closeEditModal = document.getElementById('closeEditModal');
        const cancelEdit = document.getElementById('cancelEdit');
        const editOrderForm = document.getElementById('editOrderForm');
        
        // Edit buttons
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const phone = btn.dataset.phone;
                const amount = btn.dataset.amount;
                const gig = btn.dataset.gig;
                const status = btn.dataset.status;
                
                document.getElementById('editTransactionId').value = id;
                document.getElementById('editCustomerName').value = name;
                document.getElementById('editPhoneNumber').value = phone;
                document.getElementById('editAmount').value = amount;
                document.getElementById('editDataGig').value = gig;
                document.getElementById('editStatus').value = status;
                
                editModal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            });
        });
        
        closeEditModal.addEventListener('click', () => {
            editModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
        
        cancelEdit.addEventListener('click', () => {
            editModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
        
        editOrderForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(editOrderForm);
            const data = Object.fromEntries(formData.entries());
            alert('Order updated successfully: ' + JSON.stringify(data, null, 2));
            editModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
        
        // Close edit modal when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === editModal) {
                editModal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
        
        // Delete buttons
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                if (confirm('Are you sure you want to delete this transaction?')) {
                    alert('Transaction deleted.');
                }
            });
        });
        
        // Search functionality
        const searchInput = document.querySelector('input[type="search"]');
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                alert(`Searching for: "GHS {searchInput.value}"`);
            }
        });
        
        // Notification bell click
        const notificationBell = document.querySelector('button.relative.p-2.text-gray-600');
        notificationBell.addEventListener('click', () => {
            alert('You have 3 new notifications');
        });
        
        // Highlight current page in sidebar
        const currentPage = window.location.pathname;
        const navLinks = document.querySelectorAll('nav a');
        
        navLinks.forEach(link => {
            if (link.textContent.includes('Dashboard')) {
                link.classList.add('bg-primary', 'text-white');
                link.classList.remove('hover:bg-gray-800');
            }
        });
    </script>
</body>
</html>
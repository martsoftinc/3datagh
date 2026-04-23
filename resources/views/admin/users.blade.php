@extends('admin.layout')

@section('title', 'Users Management')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Users Management</h1>
            <p class="text-gray-600 mt-1">Manage all registered users and their balances</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <!-- <button id="exportUsersBtn" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                <i class="fas fa-download mr-2"></i>
                Export Users
            </button> -->
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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
                    <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                    <span class="text-green-500 font-medium">{{ $userGrowthPercentage }}%</span>
                    <span class="ml-2">from last month</span>
                </div>
            </div>
        </div>

        <!-- This Month -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">This Month</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $thisMonthUsers }}</p>
                </div>
                <div class="p-3 bg-green-50 rounded-lg">
                    <i class="fas fa-calendar-alt text-green-500 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-500">
                    <span>New registrations</span>
                </div>
            </div>
        </div>

        <!-- Last Month -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Last Month</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $lastMonthUsers }}</p>
                </div>
                <div class="p-3 bg-purple-50 rounded-lg">
                    <i class="fas fa-calendar text-purple-500 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-500">
                    <span>Previous month registrations</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <!-- Search Form -->
                <form id="searchForm" method="GET" action="{{ route('users.index') }}" class="w-full md:w-auto">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" 
                               placeholder="Search by name, email, or phone...">
                    </div>
                </form>

                <!-- Filter Buttons -->
                <div class="flex flex-wrap items-center gap-2">
                    <button data-filter="all" 
                            class="filter-btn px-4 py-2 text-sm font-medium rounded-lg {{ request('filter') == 'all' || !request('filter') ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        All Users
                    </button>
                    <button data-filter="with_balance" 
                            class="filter-btn px-4 py-2 text-sm font-medium rounded-lg {{ request('filter') == 'with_balance' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        With Balance
                    </button>
                    <button data-filter="no_balance" 
                            class="filter-btn px-4 py-2 text-sm font-medium rounded-lg {{ request('filter') == 'no_balance' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        No Balance
                    </button>
                    <button data-filter="admins" 
                            class="filter-btn px-4 py-2 text-sm font-medium rounded-lg {{ request('filter') == 'admins' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Admins Only
                    </button>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="responsive-table-wrapper">
            <table class="responsive-table">
                <thead>
                    <tr>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Contact</th>
                        <th class="px-6 py-3">Balance</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3">Joined</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50" data-user-id="{{ $user->id }}">
                        <!-- User Info -->
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3b82f6&color=fff" 
                                     alt="{{ $user->name }}" class="w-10 h-10 rounded-full">
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                    <div class="text-sm text-gray-500">ID: {{ $user->id }}</div>
                                </div>
                            </div>
                        </td>

                        <!-- Contact -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $user->email }}</div>
                            <div class="text-sm text-gray-500">{{ $user->phone ?? 'No phone' }}</div>
                        </td>

                        <!-- Balance -->
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-lg font-bold text-gray-900">
                                         ₵ {{ number_format($user->balance, 2) }}
                                    </div>
                                    <div class="text-xs text-gray-500">Available balance</div>
                                </div>
                                <button data-action="load-wallet" data-user-id="{{ $user->id }}" 
                                        class="load-wallet-btn ml-2 px-3 py-1 bg-green-100 text-green-700 hover:bg-green-200 text-sm font-medium rounded-lg transition-colors">
                                    <i class="fas fa-plus-circle mr-1"></i> Load
                                </button>
                            </div>
                        </td>

                        <!-- Role -->
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <!-- Joined Date -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $user->created_at->format('M d, Y') }}</div>
                            <div class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</div>
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 text-right text-sm font-medium">
                            <div class="flex justify-end space-x-2">
                                <button data-action="edit" data-user-id="{{ $user->id }}" 
                                        class="edit-user-btn text-blue-600 hover:text-blue-900" title="Edit User">
                                    <i class="fas fa-edit"></i>
                                    <span class="action-text ml-1">Edit</span>
                                </button>
                                <button data-action="delete" data-user-id="{{ $user->id }}" 
                                        class="delete-user-btn text-red-600 hover:text-red-900" title="Delete User">
                                    <i class="fas fa-trash"></i>
                                    <span class="action-text ml-1">Delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-users text-4xl mb-4 text-gray-300"></i>
                            <p class="text-lg">No users found</p>
                            @if(request('search'))
                            <p class="text-sm mt-2">Try a different search term</p>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $users->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="modal">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Edit User</h2>
            <button id="closeEditModalBtn" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="editUserForm" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <!-- Name -->
                <div>
                    <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" id="edit_name" name="name" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
                </div>

                <!-- Email -->
                <div>
                    <label for="edit_email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" id="edit_email" name="email" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
                </div>

                <!-- Phone -->
                <div>
                    <label for="edit_phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" id="edit_phone" name="phone" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <!-- Balance -->
                <div>
                    <label for="edit_balance" class="block text-sm font-medium text-gray-700 mb-1">Balance GHS</label>
                    <input type="number" step="0.01" id="edit_balance" name="balance" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
                </div>

                <!-- Role -->
                <div>
                    <label for="edit_role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <select id="edit_role" name="role" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label for="edit_status" class="block text-sm font-medium text-gray-700 mb-1">Email Verified</label>
                    <select id="edit_status" name="email_verified_at" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">Not Verified</option>
                        <option value="now">Verified Now</option>
                    </select>
                </div>

                <!-- Password (Optional) -->
                <div>
                    <label for="edit_password" class="block text-sm font-medium text-gray-700 mb-1">New Password (Optional)</label>
                    <input type="password" id="edit_password" name="password" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" 
                           placeholder="Leave blank to keep current">
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-3">
                <button type="button" id="cancelEditBtn" 
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Cancel
                </button>
                <button type="submit" id="submitEditBtn" 
                        class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Update User
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Load Wallet Modal -->
<div id="loadWalletModal" class="modal">
    <div class="modal-content max-w-md">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Load Wallet</h2>
            <button id="closeLoadWalletModalBtn" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="loadWalletForm" method="POST">
            @csrf
            <input type="hidden" id="load_user_id" name="user_id">
            
            <div class="space-y-6">
                <!-- User Info -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center">
                        <img id="load_user_avatar" src="" alt="" class="w-10 h-10 rounded-full">
                        <div class="ml-3">
                            <div class="text-sm font-medium text-gray-900" id="load_user_name"></div>
                            <div class="text-sm text-gray-500" id="load_user_email"></div>
                        </div>
                    </div>
                </div>

                <!-- Current Balance -->
                <div class="bg-blue-50 border border-blue-100 rounded-lg p-4">
                    <div class="text-sm font-medium text-blue-800 mb-1">Current Balance</div>
                    <div class="text-2xl font-bold text-blue-900" id="current_balance_display">₵ 0.00</div>
                </div>

                <!-- Amount -->
                <div>
                    <label for="load_amount" class="block text-sm font-medium text-gray-700 mb-1">
                        Amount (GHS)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500">₵</span>
                        </div>
                        <input type="number" id="load_amount" name="amount" step="0.01" min="0.01" max="10000"
                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg text-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                               placeholder="0.00"
                               required>
                    </div>
                    <div class="mt-2 grid grid-cols-4 gap-2">
                        <button type="button" class="quick-amount-btn" data-amount="10" 
                                class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium">
                            ₵ 10
                        </button>
                        <button type="button" class="quick-amount-btn" data-amount="20" 
                                class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium">
                            ₵ 20
                        </button>
                        <button type="button" class="quick-amount-btn" data-amount="50" 
                                class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium">
                            ₵ 50
                        </button>
                        <button type="button" class="quick-amount-btn" data-amount="100" 
                                class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium">
                            ₵ 100
                        </button>
                    </div>
                </div>

                <!-- Payment Method -->
                <div>
                    <label for="load_payment_method" class="block text-sm font-medium text-gray-700 mb-1">
                        Payment Method
                    </label>
                    <select id="load_payment_method" name="payment_method" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="cash">Cash</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="admin_deposit">Admin Deposit</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <!-- Description -->
                <div>
                    <label for="load_description" class="block text-sm font-medium text-gray-700 mb-1">
                        Description / Notes (Optional)
                    </label>
                    <textarea id="load_description" name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                              placeholder="Add notes about this transaction..."></textarea>
                </div>

                <!-- Summary -->
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div class="text-sm font-medium text-gray-700 mb-2">Transaction Summary</div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Current Balance:</span>
                            <span class="font-medium" id="summary_current">₵ 0.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Amount to Add:</span>
                            <span class="font-medium text-green-600" id="summary_amount">₵ 0.00</span>
                        </div>
                        <div class="border-t pt-2">
                            <div class="flex justify-between text-base font-bold">
                                <span>New Balance:</span>
                                <span class="text-green-700" id="summary_new">₵ 0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-3">
                <button type="button" id="cancelLoadWalletBtn" 
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Cancel
                </button>
                <button type="submit" id="submitLoadWalletBtn" 
                        class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <i class="fas fa-plus-circle mr-2"></i>
                    Load Wallet
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Export Modal -->
<div id="exportModal" class="modal">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Export Users</h2>
            <button id="closeExportModalBtn" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="exportForm" method="GET" action="{{ route('users.export') }}">
            <div class="space-y-4">
                <!-- Format -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Export Format</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="radio" name="format" value="csv" checked class="mr-2">
                            <span>CSV</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="format" value="excel" class="mr-2">
                            <span>Excel</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="format" value="pdf" class="mr-2">
                            <span>PDF</span>
                        </label>
                    </div>
                </div>

                <!-- Date Range -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="date" name="start_date" class="px-3 py-2 border border-gray-300 rounded-lg">
                        <input type="date" name="end_date" class="px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>

                <!-- Include -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Include</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="include_balance" checked class="mr-2">
                            <span>Balance Information</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="include_contact" checked class="mr-2">
                            <span>Contact Details</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="include_metadata" class="mr-2">
                            <span>Account Metadata</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-3">
                <button type="button" id="cancelExportBtn" 
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Cancel
                </button>
                <button type="submit" id="submitExportBtn" 
                        class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    <i class="fas fa-download mr-2"></i>
                    Export
                </button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/admin/users.js') }}"></script>
@endsection
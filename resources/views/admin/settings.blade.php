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
            .responsive-table th:nth-child(4),
            .responsive-table td:nth-child(4) {
                display: none;
            }
        }
        @media (max-width: 480px) {
            .responsive-table th,
            .responsive-table td {
                padding: 0.375rem 0.125rem;
                font-size: 0.7rem;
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
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #10b981;
        }
        input:checked + .slider:before {
            transform: translateX(26px);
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
                <a href="/admin" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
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
                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition mt-10">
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
                                <p class="text-gray-600 text-sm">Configure API keys, notifications and manage admins.</p>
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
                                    placeholder="Search settings or admins..."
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
           
            <!-- Create Admin Modal -->
            <div id="createAdminModal" class="modal">
                <div class="modal-content">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-800">Create New Admin</h2>
                        <button id="closeCreateModal" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
                    </div>
                    <form id="createAdminForm">
                        <div class="mb-4">
                            <label for="createName" class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                            <input type="text" id="createName" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-4">
                            <label for="createEmail" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="createEmail" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-4">
                            <label for="createRole" class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                            <select id="createRole" name="role" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                                <option value="">Select Role</option>
                                <option value="Super Admin">Super Admin</option>
                                <option value="Admin">Admin</option>
                                <option value="Moderator">Moderator</option>
                            </select>
                        </div>
                        <div class="mb-6">
                            <label for="createPassword" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <input type="password" id="createPassword" name="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" id="cancelCreate" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Cancel</button>
                            <button type="submit" class="bg-primary hover:bg-secondary text-white font-semibold px-4 py-2 rounded-lg">Create Admin</button>
                        </div>
                    </form>
                </div>
            </div>
           
            <!-- Edit Admin Modal -->
            <div id="editAdminModal" class="modal">
                <div class="modal-content">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-800">Edit Admin</h2>
                        <button id="closeEditModal" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
                    </div>
                    <form id="editAdminForm">
                        <div class="mb-4">
                            <label for="editAdminId" class="block text-sm font-medium text-gray-700 mb-2">Admin ID</label>
                            <input type="text" id="editAdminId" name="adminId" readonly class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary readonly-input">
                        </div>
                        <div class="mb-4">
                            <label for="editName" class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                            <input type="text" id="editName" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-4">
                            <label for="editEmail" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="editEmail" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div class="mb-6">
                            <label for="editRole" class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                            <select id="editRole" name="role" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                                <option value="Super Admin">Super Admin</option>
                                <option value="Admin">Admin</option>
                                <option value="Moderator">Moderator</option>
                            </select>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" id="cancelEdit" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Cancel</button>
                            <button type="submit" class="bg-primary hover:bg-secondary text-white font-semibold px-4 py-2 rounded-lg">Update Admin</button>
                        </div>
                    </form>
                </div>
            </div>
           
            <!-- Main Dashboard Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <!-- API Settings Section -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-800">API Integrations</h2>
                        <p class="text-gray-600 text-sm">Configure your payment and notification API keys</p>
                    </div>
                    <div class="p-6">
                        <form id="apiForm">
                            <div class="mb-6">
                                <label for="paystackKey" class="block text-sm font-medium text-gray-700 mb-2">Paystack API Key</label>
                                <input type="password" id="paystackKey" name="paystackKey" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>
                            <div class="mb-6">
                                <label for="mnotifyPublic" class="block text-sm font-medium text-gray-700 mb-2">Mnotify Public Key</label>
                                <input type="text" id="mnotifyPublic" name="mnotifyPublic" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>
                            <div class="mb-6">
                                <label for="mnotifySecret" class="block text-sm font-medium text-gray-700 mb-2">Mnotify Secret Key</label>
                                <input type="password" id="mnotifySecret" name="mnotifySecret" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>
                            <button type="submit" class="bg-primary hover:bg-secondary text-white font-semibold px-4 py-2 rounded-lg">Save API Keys</button>
                        </form>
                    </div>
                </div>
               
                <!-- Notifications Section -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-800">Notifications</h2>
                        <p class="text-gray-600 text-sm">Manage notification settings</p>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900">Allow Notifications</h3>
                                <p class="text-gray-600 text-sm">Enable SMS notifications after order</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="notificationsToggle" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
               
                <!-- Admin Management Section -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800">Admin Management</h2>
                                <p class="text-gray-600 text-sm">View and manage admin users</p>
                            </div>
                            <button id="createAdminBtn" class="bg-accent hover:bg-secondary text-white font-semibold py-2 px-4 rounded-lg flex items-center">
                                <i class="fas fa-plus mr-2"></i>
                                Create Admin
                            </button>
                        </div>
                    </div>
                   
                    <!-- Responsive Table Container -->
                    <div class="responsive-table-wrapper">
                        <table class="responsive-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Created Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#A-001</td>
                                    <td>
                                        <div class="flex items-center">
                                            <img src="https://ui-avatars.com/api/?name=Super+Admin&background=3b82f6&color=fff"
                                                 alt="Super Admin"
                                                 class="w-6 h-6 rounded-full mr-2 avatar">
                                            <span>Super Admin</span>
                                        </div>
                                    </td>
                                    <td>super@admin.com</td>
                                    <td>Dec 01, 2025</td>
                                    <td class="space-x-2">
                                        <button class="edit-btn text-blue-600 hover:text-blue-800 text-sm"
                                                data-id="#A-001"
                                                data-name="Super Admin"
                                                data-email="super@admin.com"
                                                data-role="Super Admin"
                                                data-created="2025-12-01">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="delete-btn text-red-600 hover:text-red-800 text-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#A-002</td>
                                    <td>
                                        <div class="flex items-center">
                                            <img src="https://ui-avatars.com/api/?name=John+Admin&background=10b981&color=fff"
                                                 alt="John Admin"
                                                 class="w-6 h-6 rounded-full mr-2 avatar">
                                            <span>John Admin</span>
                                        </div>
                                    </td>
                                    <td>john@admin.com</td>
                                    <td>Dec 05, 2025</td>
                                    <td class="space-x-2">
                                        <button class="edit-btn text-blue-600 hover:text-blue-800 text-sm"
                                                data-id="#A-002"
                                                data-name="John Admin"
                                                data-email="john@admin.com"
                                                data-role="Admin"
                                                data-created="2025-12-05">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="delete-btn text-red-600 hover:text-red-800 text-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#A-003</td>
                                    <td>
                                        <div class="flex items-center">
                                            <img src="https://ui-avatars.com/api/?name=Jane+Moderator&background=f59e0b&color=fff"
                                                 alt="Jane Moderator"
                                                 class="w-6 h-6 rounded-full mr-2 avatar">
                                            <span>Jane Moderator</span>
                                        </div>
                                    </td>
                                    <td>jane@admin.com</td>
                                    <td>Dec 10, 2025</td>
                                    <td class="space-x-2">
                                        <button class="edit-btn text-blue-600 hover:text-blue-800 text-sm"
                                                data-id="#A-003"
                                                data-name="Jane Moderator"
                                                data-email="jane@admin.com"
                                                data-role="Moderator"
                                                data-created="2025-12-10">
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
                                Showing <span class="font-medium">3</span> of <span class="font-medium">3</span> admins
                            </div>
                            <div class="flex space-x-2">
                                <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 flex items-center">
                                    <i class="fas fa-chevron-left mr-1"></i> Previous
                                </button>
                                <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm bg-primary text-white hover:bg-secondary">1</button>
                                <button class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 flex items-center">
                                    Next <i class="fas fa-chevron-right ml-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
               
                <!-- Footer note -->
                <div class="mt-8 text-center text-gray-500 text-sm">
                    <p>Settings updated just now • <span class="text-primary">Last sync: Today at 10:30 AM</span></p>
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
       
        // Create Admin Modal functionality
        const createAdminBtn = document.getElementById('createAdminBtn');
        const createModal = document.getElementById('createAdminModal');
        const closeCreateModal = document.getElementById('closeCreateModal');
        const cancelCreate = document.getElementById('cancelCreate');
        const createAdminForm = document.getElementById('createAdminForm');
       
        createAdminBtn.addEventListener('click', () => {
            createModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        });
       
        closeCreateModal.addEventListener('click', () => {
            createModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            createAdminForm.reset();
        });
       
        cancelCreate.addEventListener('click', () => {
            createModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            createAdminForm.reset();
        });
       
        createAdminForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(createAdminForm);
            const data = Object.fromEntries(formData.entries());
            alert('Admin created successfully: ' + JSON.stringify(data, null, 2));
            createModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            createAdminForm.reset();
        });
       
        // Close create modal when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === createModal) {
                createModal.style.display = 'none';
                document.body.style.overflow = 'auto';
                createAdminForm.reset();
            }
        });
       
        // Edit Admin Modal functionality
        const editModal = document.getElementById('editAdminModal');
        const closeEditModal = document.getElementById('closeEditModal');
        const cancelEdit = document.getElementById('cancelEdit');
        const editAdminForm = document.getElementById('editAdminForm');
       
        // Edit buttons
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const email = btn.dataset.email;
                const role = btn.dataset.role;
               
                document.getElementById('editAdminId').value = id;
                document.getElementById('editName').value = name;
                document.getElementById('editEmail').value = email;
                document.getElementById('editRole').value = role;
               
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
       
        editAdminForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(editAdminForm);
            const data = Object.fromEntries(formData.entries());
            alert('Admin updated successfully: ' + JSON.stringify(data, null, 2));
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
                if (confirm('Are you sure you want to delete this admin?')) {
                    alert('Admin deleted.');
                }
            });
        });
       
        // API Form submit
        document.getElementById('apiForm').addEventListener('submit', (e) => {
            e.preventDefault();
            alert('API keys saved successfully.');
        });
       
        // Notifications toggle
        document.getElementById('notificationsToggle').addEventListener('change', (e) => {
            const status = e.target.checked ? 'enabled' : 'disabled';
            alert(`Notifications ${status}.`);
        });
       
        // Search functionality
        const searchInput = document.querySelector('input[type="search"]');
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                alert(`Searching for: "${searchInput.value}"`);
            }
        });
       
        // Notification bell click
        const notificationBell = document.querySelector('button.relative.p-2.text-gray-600');
        notificationBell.addEventListener('click', () => {
            alert('You have 3 new notifications');
        });
       
        // Highlight current page in sidebar
        const navLinks = document.querySelectorAll('nav a');
       
        navLinks.forEach(link => {
            if (link.textContent.includes('Settings')) {
                link.classList.add('bg-primary', 'text-white');
                link.classList.remove('hover:bg-gray-800');
            }
        });
    </script>
</body>
</html>
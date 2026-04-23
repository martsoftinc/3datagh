/**
 * Admin Users Management Script
 * Handles user management, wallet loading, and modal interactions
 */

class UsersManager {
    constructor() {
        this.csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        this.currentUserData = null;
        this.init();
    }

    init() {
        this.bindEvents();
    }

    bindEvents() {
        // Search form
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    document.getElementById('searchForm').submit();
                }
            });
        }

        // Filter buttons
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', () => {
                this.filterUsers(button.dataset.filter);
            });
        });

        // Edit user buttons
        document.querySelectorAll('.edit-user-btn').forEach(button => {
            button.addEventListener('click', () => {
                this.loadUserData(button.dataset.userId);
            });
        });

        // Delete user buttons
        document.querySelectorAll('.delete-user-btn').forEach(button => {
            button.addEventListener('click', () => {
                this.deleteUser(button.dataset.userId);
            });
        });

        // Load wallet buttons
        document.querySelectorAll('.load-wallet-btn').forEach(button => {
            button.addEventListener('click', () => {
                this.loadUserWalletData(button.dataset.userId);
            });
        });

        // Quick amount buttons
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('quick-amount-btn')) {
                const amount = e.target.dataset.amount;
                document.getElementById('load_amount').value = amount;
                this.updateWalletSummary();
            }
        });

        // Amount input change
        const loadAmountInput = document.getElementById('load_amount');
        if (loadAmountInput) {
            loadAmountInput.addEventListener('input', () => this.updateWalletSummary());
        }

        // Modal close buttons
        this.setupModalCloseButtons();

        // Form submissions
        this.setupFormSubmissions();

        // Keyboard events
        this.setupKeyboardEvents();
    }

    // ===== MODAL FUNCTIONS =====

    openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'block';
            const overlay = document.getElementById('overlay');
            if (overlay) overlay.classList.add('active');
        }
    }

    closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
            const overlay = document.getElementById('overlay');
            if (overlay) overlay.classList.remove('active');
        }
    }

    setupModalCloseButtons() {
        // Close edit modal
        const closeEditModalBtn = document.getElementById('closeEditModalBtn');
        if (closeEditModalBtn) {
            closeEditModalBtn.addEventListener('click', () => this.closeModal('editUserModal'));
        }

        // Close load wallet modal
        const closeLoadWalletModalBtn = document.getElementById('closeLoadWalletModalBtn');
        if (closeLoadWalletModalBtn) {
            closeLoadWalletModalBtn.addEventListener('click', () => this.closeModal('loadWalletModal'));
        }

        // Close export modal
        const closeExportModalBtn = document.getElementById('closeExportModalBtn');
        if (closeExportModalBtn) {
            closeExportModalBtn.addEventListener('click', () => this.closeModal('exportModal'));
        }

        // Cancel buttons
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        if (cancelEditBtn) {
            cancelEditBtn.addEventListener('click', () => this.closeModal('editUserModal'));
        }

        const cancelLoadWalletBtn = document.getElementById('cancelLoadWalletBtn');
        if (cancelLoadWalletBtn) {
            cancelLoadWalletBtn.addEventListener('click', () => this.closeModal('loadWalletModal'));
        }

        const cancelExportBtn = document.getElementById('cancelExportBtn');
        if (cancelExportBtn) {
            cancelExportBtn.addEventListener('click', () => this.closeModal('exportModal'));
        }

        // Close modals when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === document.getElementById('editUserModal')) {
                this.closeModal('editUserModal');
            }
            if (e.target === document.getElementById('loadWalletModal')) {
                this.closeModal('loadWalletModal');
            }
            if (e.target === document.getElementById('exportModal')) {
                this.closeModal('exportModal');
            }
        });
    }

    setupKeyboardEvents() {
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeModal('editUserModal');
                this.closeModal('loadWalletModal');
                this.closeModal('exportModal');
            }
        });
    }

    // ===== USER MANAGEMENT =====

    async loadUserData(userId) {
        try {
            const response = await fetch(`/users/${userId}`);
            if (!response.ok) throw new Error('Failed to load user data');
            
            const user = await response.json();
            
            // Populate form fields
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_phone').value = user.phone || '';
            document.getElementById('edit_balance').value = user.balance;
            document.getElementById('edit_role').value = user.role;
            document.getElementById('edit_status').value = user.email_verified_at ? 'now' : '';
            
            // Set form action
            document.getElementById('editUserForm').action = `/users/${userId}`;
            
            this.openModal('editUserModal');
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to load user data');
        }
    }

    async deleteUser(userId) {
        if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
            return;
        }
        
        try {
            const response = await fetch(`/users/${userId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Content-Type': 'application/json'
                }
            });
            
            if (response.ok) {
                location.reload();
            } else {
                alert('Failed to delete user');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to delete user');
        }
    }

    async loadUserWalletData(userId) {
        try {
            const response = await fetch(`/users/${userId}`);
            if (!response.ok) throw new Error('Failed to load user data');
            
            const user = await response.json();
            this.currentUserData = user;
            
            // Populate modal fields
            document.getElementById('load_user_id').value = user.id;
            document.getElementById('load_user_avatar').src = 
                `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&background=3b82f6&color=fff`;
            document.getElementById('load_user_name').textContent = user.name;
            document.getElementById('load_user_email').textContent = user.email;
            document.getElementById('current_balance_display').textContent = `₵ ${parseFloat(user.balance).toFixed(2)}`;
            
            // Set form action
            document.getElementById('loadWalletForm').action = `/users/${userId}/load-wallet`;
            
            // Update summary
            this.updateWalletSummary();
            
            this.openModal('loadWalletModal');
            
            // Focus amount field
            setTimeout(() => {
                document.getElementById('load_amount').focus();
            }, 100);
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to load user data');
        }
    }

    updateWalletSummary() {
        const currentBalanceText = document.getElementById('current_balance_display').textContent;
        const currentBalance = parseFloat(currentBalanceText.replace('₵ ', '')) || 0;
        const amount = parseFloat(document.getElementById('load_amount').value) || 0;
        
        document.getElementById('summary_current').textContent = `₵ ${currentBalance.toFixed(2)}`;
        document.getElementById('summary_amount').textContent = `₵ ${amount.toFixed(2)}`;
        document.getElementById('summary_new').textContent = `₵ ${(currentBalance + amount).toFixed(2)}`;
    }

    filterUsers(filter) {
        const url = new URL(window.location.href);
        url.searchParams.set('filter', filter);
        window.location.href = url.toString();
    }

    // ===== FORM HANDLING =====

    setupFormSubmissions() {
        // Edit form
        const editUserForm = document.getElementById('editUserForm');
        if (editUserForm) {
            editUserForm.addEventListener('submit', (e) => this.handleFormSubmit(e, 'submitEditBtn', 'Updating...'));
        }

        // Load wallet form
        const loadWalletForm = document.getElementById('loadWalletForm');
        if (loadWalletForm) {
            loadWalletForm.addEventListener('submit', (e) => this.handleLoadWalletSubmit(e));
        }

        // Export form
        const exportForm = document.getElementById('exportForm');
        if (exportForm) {
            exportForm.addEventListener('submit', (e) => this.handleFormSubmit(e, 'submitExportBtn', 'Exporting...'));
        }
    }

    async handleFormSubmit(e, submitBtnId, loadingText) {
        const submitBtn = document.getElementById(submitBtnId);
        if (submitBtn) {
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin mr-2"></i> ${loadingText}`;
            submitBtn.disabled = true;
            
            // Re-enable button after 5 seconds in case of error
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        }
    }

    async handleLoadWalletSubmit(e) {
        e.preventDefault();
        
        const form = e.target;
        const submitBtn = document.getElementById('submitLoadWalletBtn');
        const originalText = submitBtn.innerHTML;
        
        try {
            // Disable button and show loading
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
            submitBtn.disabled = true;
            
            const formData = new FormData(form);
            
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Show success message
                this.showNotification('Wallet loaded successfully!', 'success');
                
                // Update the balance in the table
                const userId = document.getElementById('load_user_id').value;
                this.updateUserBalanceInTable(userId, data.new_balance);
                
                // Close modal
                this.closeModal('loadWalletModal');
                
                // Reset form
                form.reset();
            } else {
                this.showNotification(data.message || 'Failed to load wallet', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            this.showNotification('Failed to load wallet. Please try again.', 'error');
        } finally {
            // Restore button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    }

    updateUserBalanceInTable(userId, newBalance) {
        const userRow = document.querySelector(`tr[data-user-id="${userId}"]`);
        if (userRow) {
            const balanceCell = userRow.querySelector('.text-lg.font-bold.text-gray-900');
            if (balanceCell) {
                balanceCell.textContent = `₵ ${parseFloat(newBalance).toFixed(2)}`;
            }
        }
    }

    showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-lg shadow-lg ${
            type === 'success' ? 'bg-green-100 text-green-800 border border-green-200' :
            type === 'error' ? 'bg-red-100 text-red-800 border border-red-200' :
            'bg-blue-100 text-blue-800 border border-blue-200'
        }`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${
                    type === 'success' ? 'fa-check-circle' :
                    type === 'error' ? 'fa-times-circle' :
                    'fa-info-circle'
                } mr-2"></i>
                <span>${message}</span>
                <button class="ml-4 text-gray-500 hover:text-gray-700" onclick="this.parentElement.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 5000);
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.usersManager = new UsersManager();
    
    // Export button
    const exportUsersBtn = document.getElementById('exportUsersBtn');
    if (exportUsersBtn) {
        exportUsersBtn.addEventListener('click', () => window.usersManager.openModal('exportModal'));
    }
});
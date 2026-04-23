@extends('admin.layout')

@section('content')
<div class="container-fluid px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Data Packages Management</h1>
        <a href="{{ route('data-packages.create') }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition flex items-center">
            <i class="ri-add-line mr-2"></i> Add New Package
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter by Network</label>
                <select id="filter-network" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary px-3 py-2">
                    <option value="">All Networks</option>
                    @foreach($networks as $key => $name)
                        <option value="{{ $key }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter by Status</label>
                <select id="filter-status" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary px-3 py-2">
                    <option value="">All Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            
            <!-- Reset Filter Button -->
            <div class="flex items-end">
                <button id="reset-filters" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition w-full">
                    Reset Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Packages Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-16">
                            Sort
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Package
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Network
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Price
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody id="sortable" class="bg-white divide-y divide-gray-200">
                    @foreach($packages as $package)
                    <tr data-id="{{ $package->id }}" class="package-row hover:bg-gray-50 transition-colors" 
                        data-network="{{ $package->network }}"
                        data-status="{{ $package->is_active ? '1' : '0' }}">
                        
                        <!-- Sort Handle -->
                        <!-- Sort Handle -->
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center justify-center cursor-move text-gray-700 hover:text-gray-900 font-semibold drag-handle">
                                ☰
                            </div>
                        </td>
                        
                        <td class="px-4 py-3">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $package->name }}</div>
                                <div class="text-sm text-gray-500">{{ $package->size }}</div>
                                @if($package->description)
                                <div class="text-xs text-gray-400 mt-1">{{ Str::limit($package->description, 50) }}</div>
                                @endif
                            </div>
                        </td>
                        
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $package->network === 'mtn' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($package->network === 'telecel' ? 'bg-red-100 text-red-800' : 
                                   ($package->network === 'airtel-bigtime' ? 'bg-blue-100 text-blue-800' : 
                                   'bg-purple-100 text-purple-800')) }}">
                                {{ \App\Models\DataPackage::getNetworks()[$package->network] ?? $package->network }}
                            </span>
                        </td>
                        
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">₵ {{ number_format($package->price, 2) }}</div>
                            <div class="text-xs text-gray-500">{{ $package->delivery_time }}</div>
                        </td>
                        
                        <td class="px-4 py-3 whitespace-nowrap">
                            <button onclick="toggleStatus({{ $package->id }})" 
                                    class="status-toggle inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                           {{ $package->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200' }} transition-colors">
                                {{ $package->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </td>
                        
                        <!-- Actions Column -->
                        <!-- Actions Column -->
<td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
    <div class="flex items-center gap-3">

        <!-- Edit Button -->
        <a href="{{ route('data-packages.edit', $package->id) }}" 
           class="inline-flex items-center justify-center text-blue-600 hover:text-blue-800 bg-blue-100 hover:bg-blue-200 p-2 rounded transition"
           title="Edit">
            Edit
        </a>

        <!-- Delete Button -->
        <form action="{{ route('data-packages.destroy', $package->id) }}" 
              method="POST" 
              onsubmit="return confirm('Are you sure you want to delete this package?')">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    class="inline-flex items-center justify-center text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 p-2 rounded transition"
                    title="Delete">
                Delete
            </button>
        </form>

    </div>
</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($packages->isEmpty())
        <div class="text-center py-12">
            <i class="ri-inbox-line text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-500">No data packages found. Create your first one!</p>
        </div>
        @endif
    </div>
</div>

<style>
.package-row {
    transition: background-color 0.2s;
}

.package-row.sortable-ghost {
    opacity: 0.4;
    background-color: #f3f4f6;
}

.package-row.sortable-chosen {
    background-color: #f9fafb;
}

.drag-handle {
    cursor: move;
    user-select: none;
}

.drag-handle:hover {
    color: #6b7280;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Sortable
    const sortableElement = document.getElementById('sortable');
    if (sortableElement) {
        const sortable = new Sortable(sortableElement, {
            animation: 150,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            handle: '.drag-handle',
            onEnd: function(evt) {
                updateSortOrder();
            }
        });
    }

    // Filter functionality
    const filterNetwork = document.getElementById('filter-network');
    const filterStatus = document.getElementById('filter-status');
    const resetFilters = document.getElementById('reset-filters');
    
    if (filterNetwork) {
        filterNetwork.addEventListener('change', filterPackages);
    }
    
    if (filterStatus) {
        filterStatus.addEventListener('change', filterPackages);
    }
    
    if (resetFilters) {
        resetFilters.addEventListener('click', function() {
            if (filterNetwork) filterNetwork.value = '';
            if (filterStatus) filterStatus.value = '';
            filterPackages();
        });
    }

    function filterPackages() {
        const network = filterNetwork ? filterNetwork.value : '';
        const status = filterStatus ? filterStatus.value : '';
        
        document.querySelectorAll('.package-row').forEach(row => {
            const showNetwork = !network || row.dataset.network === network;
            const showStatus = !status || row.dataset.status === status;
            
            row.style.display = (showNetwork && showStatus) ? '' : 'none';
        });
    }

    function updateSortOrder() {
        const items = [];
        document.querySelectorAll('#sortable tr[data-id]').forEach((row, index) => {
            items.push({
                id: row.dataset.id,
                sort_order: index + 1
            });
        });

        fetch('{{ route("data-packages.reorder") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ items: items })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Order updated successfully!', 'success');
            } else {
                showToast('Error updating order', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error updating order', 'error');
        });
    }

    window.toggleStatus = function(packageId) {
        if (!confirm('Are you sure you want to change the status of this package?')) {
            return;
        }
        
        fetch(`/admin/data-packages/${packageId}/toggle-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const button = document.querySelector(`[onclick="toggleStatus(${packageId})"]`);
                if (button) {
                    if (data.is_active) {
                        button.className = 'status-toggle inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 hover:bg-green-200';
                        button.textContent = 'Active';
                    } else {
                        button.className = 'status-toggle inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 hover:bg-red-200';
                        button.textContent = 'Inactive';
                    }
                }
                showToast(data.message, 'success');
            } else {
                showToast(data.message || 'Error updating status', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error updating status', 'error');
        });
    }

    function showToast(message, type) {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 px-4 py-3 rounded-lg shadow-lg z-50 transition-all duration-300 transform translate-x-full ${
            type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        }`;
        toast.textContent = message;
        document.body.appendChild(toast);
        
        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-x-full');
            toast.classList.add('translate-x-0');
        }, 10);
        
        // Remove toast after 3 seconds
        setTimeout(() => {
            toast.classList.remove('translate-x-0');
            toast.classList.add('translate-x-full');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 3000);
    }
    
    // Initial filter to show all
    filterPackages();
});
</script>
@endsection
@extends('admin.layout')

@section('title', 'Order Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Order Details</h1>
            <p class="text-gray-600 mt-1">Transaction ID: {{ $order->transaction_id }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.orders.index') }}" 
               class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                <i class="fas fa-arrow-left mr-2"></i> Back to Orders
            </a><!-- 
            <a href="{{ route('admin.orders.edit', $order->id) }}" 
               class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition">
                <i class="fas fa-edit mr-2"></i> Edit Order
            </a> -->
        </div>
    </div>

    <!-- Order Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Summary -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Order ID</p>
                        <p class="font-semibold">#{{ $order->id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Transaction ID</p>
                        <p class="font-mono text-sm">{{ $order->transaction_id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Date</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y h:i A') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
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
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Customer Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Customer Name</p>
                        <p class="font-semibold">{{ $order->customer_name ?? 'Guest Customer' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Customer Email</p>
                        <p class="font-semibold">{{ $order->customer_email ?? 'No email' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Recipient Phone</p>
                        <p class="font-semibold">{{ $order->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">User ID</p>
                        <p class="font-semibold">{{ $order->user_id ?? 'Guest' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            <!-- Data Plan Details -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Data Plan</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Network</p>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                            {{ $order->network == 'MTN' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $order->network == 'Airtel' ? 'bg-red-100 text-red-800' : '' }}
                            {{ $order->network == 'Telecel' ? 'bg-red-100 text-red-800' : '' }}
                          
                            {{ $order->network }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Data Size</p>
                        <p class="text-2xl font-bold text-primary">{{ $order->size }} GB</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Price</p>
                        <p class="text-2xl font-bold text-gray-900">GHS {{ number_format($order->price, 2) }}</p>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Additional Information</h2>
                <div class="space-y-3">
                    @if($order->completed_at)
                    <div>
                        <p class="text-sm text-gray-600">Completed At</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::parse($order->completed_at)->format('M d, Y h:i A') }}</p>
                    </div>
                    @endif
                    
                    @if($order->notes)
                    <div>
                        <p class="text-sm text-gray-600">Notes</p>
                        <p class="font-semibold">{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
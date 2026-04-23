@extends('user.layout')
@section('content')
<div class="w-full max-w-6xl mx-auto py-6" x-data="walletApp()">
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900 md:text-3xl">Load Your Wallet</h2>
        <p class="text-gray-600 mt-2">Add funds to your wallet for seamless purchases</p>
    </div>

    <!-- Current Balance Card -->
    <div class="p-6 mb-6 rounded-2xl bg-gradient-to-r from-primary to-primary-variant shadow-lg">
        <div class="flex flex-col items-center justify-between md:flex-row">
            <div>
                <p class="text-white/80 text-sm">Current Balance</p>
                <div class="flex items-center mt-2 space-x-3">
                    <i class="text-2xl text-yellow-400 ri-wallet-3-line"></i>
                    <span class="text-3xl font-bold text-white">₵ {{ number_format(auth()->user()->balance, 2) }}</span>
                </div>
            </div>
            <div class="mt-4 text-center md:mt-0">
                <p class="text-white/80 text-sm">User ID: GD-{{ auth()->user()->id }}</p>
            </div>
        </div>
    </div>

    <!-- Quick Amount Buttons -->
    <div class="mb-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-900">Quick Select</h3>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <template x-for="amount in quickAmounts" :key="amount">
                <button @click="selectedAmount = amount; amountInput = amount" 
                        :class="selectedAmount === amount ? 'bg-primary border-primary text-white' : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50'"
                        class="flex flex-col items-center justify-center p-4 transition-all duration-200 border-2 rounded-xl shadow-sm">
                    <span class="text-xl font-bold">₵ <span x-text="amount"></span></span>
                    <span class="text-xs text-gray-500 mt-1">GHS</span>
                </button>
            </template>
        </div>
    </div>

    <!-- Amount Input Form -->
    <div class="p-6 rounded-2xl bg-white shadow-md border border-gray-200">
        <h3 class="mb-6 text-xl font-semibold text-gray-900">Enter Amount</h3>
        <form @submit.prevent="initiatePayment">
            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-700">Amount (GHS)</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xl text-gray-600">₵</span>
                    <input type="number" 
                           x-model="amountInput"
                           @input="selectedAmount = null"
                           step="0.01" 
                           min="1" 
                           max="5000" 
                           required
                           class="pl-12 w-full p-4 text-lg font-semibold bg-gray-50 border border-gray-300 rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/30 focus:outline-none text-gray-900"
                           placeholder="Enter amount">
                </div>
                <p class="mt-2 text-sm text-gray-500">Minimum: ₵ 1.00 | Maximum: ₵ 5,000.00</p>
            </div>

            <!-- Pay with Paystack Button -->
            <button type="submit" 
                    :disabled="loading" 
                    class="flex items-center justify-center w-full p-4 space-x-3 text-lg font-semibold text-white transition-all duration-300 rounded-xl bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg hover:shadow-xl">
                <template x-if="loading">
                    <i class="ri-loader-4-line animate-spin"></i>
                </template>
                <template x-if="!loading">
                    <i class="ri-bank-card-line"></i>
                </template>
                <span x-text="loading ? 'Processing...' : 'Pay with Paystack'"></span>
            </button>
        </form>
    </div>

    <!-- Recent Transactions -->
    <div class="mt-8">
        <h3 class="mb-4 text-xl font-semibold text-gray-900">Recent Transactions</h3>
        <div class="overflow-hidden rounded-xl bg-white shadow-md border border-gray-200">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr class="border-b border-gray-200">
                            <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Date</th>
                            <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Amount</th>
                            <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Reference</th>
                            <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $transaction)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 text-sm text-gray-600">{{ $transaction->created_at->format('M d, H:i') }}</td>
                            <td class="py-3 px-4 text-sm font-semibold text-green-600">+₵ {{ number_format($transaction->amount, 2) }}</td>
                            <td class="py-3 px-4 text-sm text-gray-500">{{ Str::limit($transaction->reference, 15) }}</td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center">
                                <i class="text-4xl text-gray-300 ri-history-line"></i>
                                <p class="mt-3 text-gray-500">No transactions yet</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Alpine.js Component -->
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('walletApp', () => ({
        loading: false,
        selectedAmount: null,
        amountInput: '',
        quickAmounts: [10, 20, 50, 100],
        
        initiatePayment() {
            if (!this.amountInput || parseFloat(this.amountInput) < 1) {
                alert('Please enter a valid amount');
                return;
            }
            
            this.loading = true;
            
            fetch('/api/paystack/initialize', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    amount: parseFloat(this.amountInput),
                    email: '{{ auth()->user()->email }}'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.authorization_url) {
                    window.location.href = data.data.authorization_url;
                } else {
                    alert('Payment initialization failed: ' + (data.message || 'Unknown error'));
                    this.loading = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                this.loading = false;
            });
        }
    }));
});
</script>
@endsection
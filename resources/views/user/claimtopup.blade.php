@extends('user.layout') 

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center">
                    <i class="ri-wallet-3-fill text-2xl text-primary"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Claim Wallet Top-Up</h1>
                    <p class="text-gray-600">Provide the transaction ID to complete your top-up</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Balance and Limits Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Current Balance -->
        <div class="bg-gradient-to-r from-primary to-primary-variant rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm">Current Balance</p>
                    <h2 class="text-3xl font-bold text-white mt-2">₵{{ number_format(auth()->user()->balance, 2) }}</h2>
                </div>
                <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center">
                    <i class="ri-wallet-3-line text-2xl text-white"></i>
                </div>
            </div>
        </div>

        <!-- Transaction Limits -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center">
                    <i class="ri-shield-check-line text-xl text-red-600"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Transaction Limits</h3>
                    <div class="mt-2 space-y-1">
                        <p class="text-sm text-gray-600">
                            <span class="font-medium">Daily limit:</span> ₵5,000
                        </p>
                        <p class="text-sm text-gray-600">
                            <span class="font-medium">Single transaction:</span> ₵1,000
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- How it Works Section -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">How claiming a top-up works</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Step 1 -->
            <div class="bg-gray-50 rounded-xl p-5">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center">
                        <span class="font-bold text-primary text-lg">1</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800 text-lg mb-2">Send Payment</h3>
                        <p class="text-gray-600">
                            Send your payment to the Mobile Money Number 
                            <span class="font-bold text-primary text-lg">054 021 0522</span><br>
                            <span class="text-bg">Name: <span class="font-semibold">Atiwine Paul Anorga</span></span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="bg-gray-50 rounded-xl p-5">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center">
                        <span class="font-bold text-primary text-lg">2</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800 text-lg mb-2">Copy Transaction ID</h3>
                        <p class="text-gray-600">
                            When you receive the network's payment confirmation SMS, 
                            copy the transaction ID shown in that message.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="bg-gray-50 rounded-xl p-5">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center">
                        <span class="font-bold text-primary text-lg">3</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800 text-lg mb-2">Paste & Claim</h3>
                        <p class="text-gray-600">
                            Paste the transaction ID below and click Claim Funds 
                            to credit your wallet instantly.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Important Note -->
        <div class="mt-8 p-5 bg-yellow-50 border border-yellow-200 rounded-xl">
            <div class="flex items-start space-x-3">
                <i class="ri-information-line text-yellow-600 text-xl mt-0.5"></i>
                <div>
                    <h4 class="font-semibold text-yellow-800 text-lg">Important Note</h4>
                    <div class="mt-2 grid grid-cols-1 lg:grid-cols-2 gap-3">
                        <div class="flex items-start space-x-2">
                            <i class="ri-checkbox-circle-line text-green-600 mt-0.5"></i>
                            <p class="text-yellow-700">Ensure the transaction ID is correct and from a valid payment</p>
                        </div>
                        <div class="flex items-start space-x-2">
                            <i class="ri-time-line text-blue-600 mt-0.5"></i>
                            <p class="text-yellow-700">Funds will be credited within 1-5 minutes</p>
                        </div>
                        <div class="flex items-start space-x-2">
                            <i class="ri-customer-service-line text-purple-600 mt-0.5"></i>
                            <p class="text-yellow-700">Contact support if you encounter any issues</p>
                        </div>
                        <div class="flex items-start space-x-2">
                            <i class="ri-money-dollar-circle-line text-red-600 mt-0.5"></i>
                            <p class="text-yellow-700 font-semibold">Minimum top-up amount: GHC 10</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Claim Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Transaction ID Input -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Enter Transaction ID</h2>
                    <p class="text-gray-600">Paste the transaction reference you received after your payment</p>
                </div>

                <!-- Success/Error Messages -->
                @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-xl">
                    <div class="flex items-center">
                        <i class="ri-checkbox-circle-fill text-green-600 mr-2"></i>
                        <span class="text-green-800">{{ session('success') }}</span>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                    <div class="flex items-center">
                        <i class="ri-error-warning-fill text-red-600 mr-2"></i>
                        <span class="text-red-800">{{ session('error') }}</span>
                    </div>
                </div>
                @endif

                @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                    <div class="flex items-center">
                        <i class="ri-error-warning-fill text-red-600 mr-2"></i>
                        <div>
                            @foreach($errors->all() as $error)
                            <p class="text-red-800">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Claim Form -->
                <form action="{{ route('claim.topup') }}" method="POST" id="claimForm">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="transaction_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Transaction ID
                            </label>
                            <div class="relative">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <i class="ri-key-2-line text-gray-400"></i>
                                </div>
                                <input 
                                    type="text" 
                                    id="transaction_id" 
                                    name="transaction_id" 
                                    placeholder="Enter transaction ID from payment confirmation" 
                                    required
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition-colors"
                                    value="{{ old('transaction_id') }}"
                                >
                            </div>
                            <p class="mt-2 text-sm text-gray-500">
                                <i class="ri-information-line mr-1"></i>
                                The transaction ID is found in your payment confirmation SMS
                            </p>
                        </div>

                        <button 
                            type="submit" 
                            id="claimButton"
                            class="w-full py-4 bg-gradient-to-r from-primary to-primary-variant text-white font-semibold rounded-xl hover:opacity-90 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                            :disabled="isLoading"
                            @click="isLoading = true; document.getElementById('claimForm').submit()"
                        >
                            <i class="ri-wallet-3-line" x-show="!isLoading"></i>
                            <i class="ri-loader-4-line animate-spin" x-show="isLoading"></i>
                            <span class="font-bold" x-text="isLoading ? 'Processing...' : 'Claim Funds'"></span>
                        </button>

                        <div class="text-center pt-4">
                            <p class="text-sm text-gray-500">
                                <i class="ri-shield-check-line mr-1 text-green-600"></i>
                                Secure & instant wallet credit
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Support & Quick Info Section -->
        <div class="lg:col-span-1">
            <div class="space-y-6">
                <!-- Support Card -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                            <i class="ri-customer-service-2-line text-2xl text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Need Help?</h3>
                            <p class="text-sm text-gray-600">Our support team is here for you</p>
                        </div>
                    </div>
                    
                    <a href="https://api.whatsapp.com/send?phone=233540210522" 
                       class="block w-full py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-medium rounded-xl hover:opacity-90 transition-all text-center">
                        <i class="ri-chat-3-line mr-2"></i>
                        Contact Support
                    </a>
                    
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <div class="space-y-2">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="ri-time-line mr-2 text-green-600"></i>
                                <span>Response time: <span class="font-medium">Within 15 minutes</span></span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="ri-phone-line mr-2 text-purple-600"></i>
                                <span>Support: <span class="font-medium">054 021 0522</span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Tips -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Quick Tips</h3>
                    <div class="space-y-3">
                        <div class="flex items-start space-x-3 p-3 bg-green-50 rounded-lg">
                            <i class="ri-checkbox-circle-line text-green-600 mt-0.5"></i>
                            <p class="text-sm text-green-800">Ensure you copy the exact transaction ID from SMS</p>
                        </div>
                        <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-lg">
                            <i class="ri-alarm-warning-line text-blue-600 mt-0.5"></i>
                            <p class="text-sm text-blue-800">Only claim payments sent to the correct number</p>
                        </div>
                        <div class="flex items-start space-x-3 p-3 bg-purple-50 rounded-lg">
                            <i class="ri-lightbulb-flash-line text-purple-600 mt-0.5"></i>
                            <p class="text-sm text-purple-800">You can claim multiple payments in a day (up to ₵5,000)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Claims -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">Recent Top-Up Claims</h2>
            <a href="" class="text-primary hover:text-primary-variant font-medium">
                View All
            </a>
        </div>
        
        @if(isset($recentClaims) && count($recentClaims) > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Date</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Transaction ID</th>
                        <!-- <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Amount</th> -->
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentClaims as $claim)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3 px-4 text-sm text-gray-700">
                            {{ $claim->created_at->format('M d, Y H:i') }}
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-700 font-mono">
                            {{ $claim->transaction_id}}
                        </td>
                        <!--
                        <td class="py-3 px-4 text-sm font-medium text-green-600">
                            +₵{{ number_format($claim->amount, 2) }}
                        </td>-->
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                {{ $claim->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($claim->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                   'bg-red-100 text-red-800') }}">
                                {{ ucfirst($claim->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-8">
            <i class="ri-history-line text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">No recent claims found</p>
            <p class="text-gray-400 text-sm mt-1">Your recent claims will appear here</p>
        </div>
        @endif
    </div>
</div>

<script>
// Auto-dismiss success/error messages
setTimeout(() => {
    const messages = document.querySelectorAll('.bg-green-50, .bg-red-50');
    messages.forEach(el => {
        el.style.display = 'none';
    });
}, 5000);

// Enable button after form submission attempt
document.getElementById('claimForm')?.addEventListener('submit', function() {
    const button = document.getElementById('claimButton');
    if (button) {
        setTimeout(() => {
            button.disabled = false;
        }, 3000);
    }
});

// Copy transaction ID from clipboard if available
document.addEventListener('DOMContentLoaded', function() {
    const transactionIdField = document.getElementById('transaction_id');
    
    if (transactionIdField) {
        // Focus on the field
        transactionIdField.focus();
        
        // Add paste event listener
        transactionIdField.addEventListener('paste', function(e) {
            setTimeout(() => {
                // Trim and clean the pasted value
                this.value = this.value.trim();
            }, 10);
        });
    }

    // Add enter key to submit form
    document.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && document.activeElement === transactionIdField) {
            e.preventDefault();
            document.getElementById('claimForm').submit();
        }
    });
});
</script>
@endsection
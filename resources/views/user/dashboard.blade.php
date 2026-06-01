@extends('user.layout')
@section('content')

<div x-data="packagesApp" 
     x-init="init()"
     class="pt-7 h-full relative">
    
    <!-- Become Dealer Section for Agents -->
    <div class="mb-8">
        <div class="p-6 rounded-2xl shadow-lg bg-primary-variant">
            <div class="flex flex-col items-center text-center text-white">
                <div class="mb-4">
                    <i class="text-4xl text-white ri-user-star-line"></i>
                </div>
                <h3 class="mb-2 text-xl font-bold">Ready to Upgrade?</h3>
                <p class="mb-4 text-white">Upgrade to Agent role to unlock additional features and benefits.</p>
                <div wire:snapshot="{&quot;data&quot;:{&quot;showModal&quot;:false,&quot;isProcessing&quot;:false,&quot;registrationFee&quot;:[null,{&quot;class&quot;:&quot;App\\Models\\Fee&quot;,&quot;key&quot;:2,&quot;s&quot;:&quot;mdl&quot;}],&quot;userBalance&quot;:0,&quot;insufficientBalance&quot;:false,&quot;pendingPayment&quot;:null,&quot;attemptsRemaining&quot;:5,&quot;ipAttemptsRemaining&quot;:5,&quot;lockoutTime&quot;:0,&quot;ipLockoutTime&quot;:0,&quot;emailLockoutTime&quot;:0},&quot;memo&quot;:{&quot;id&quot;:&quot;mZDmNqgrPNk7EI7iZEPS&quot;,&quot;name&quot;:&quot;include.become-dealer&quot;,&quot;path&quot;:&quot;dashboard&quot;,&quot;method&quot;:&quot;GET&quot;,&quot;children&quot;:[],&quot;scripts&quot;:[],&quot;assets&quot;:[],&quot;errors&quot;:[],&quot;locale&quot;:&quot;en&quot;},&quot;checksum&quot;:&quot;15ca9b3a9d24519fcaa5b64b57720a67813a401256470e48ab30b49d22168b57&quot;}" wire:effects="[]" wire:id="mZDmNqgrPNk7EI7iZEPS">
                    <a href="https://api.whatsapp.com/send?phone=233540210522"
   target="_blank"
   class="inline-flex items-center px-6 py-3 font-semibold text-white rounded-xl border shadow-lg backdrop-blur-sm transition-all duration-300 bg-white/20 hover:bg-white/30 border-white/30">
    <i class="mr-2 ri-user-star-line"></i>
    Become an Agent
</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Load Wallet Notice -->
    <div class="mb-6">
        <div class="overflow-hidden relative p-6 bg-gradient-to-br rounded-2xl border-2 shadow-lg transition-all duration-300 from-primary via-primary to-primary/90 border-primary-variant/20 hover:shadow-xl">
            <!-- Decorative Background Elements -->
            <div class="absolute top-0 right-0 -mt-10 -mr-10 w-32 h-32 rounded-full bg-primary-variant/10"></div>
            <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-24 h-24 rounded-full bg-primary-variant/10"></div>
            <div class="flex relative flex-col gap-4 justify-between items-center md:flex-row">
                <!-- Icon and Message -->
                <div class="flex gap-4 items-center">
                    <div class="flex flex-shrink-0 justify-center items-center w-14 h-14 rounded-xl backdrop-blur-sm bg-primary-variant/20 animate-bounce-slow">
                        <i class="text-3xl text-white ri-wallet-3-line"></i>
                    </div>
                    <div>
                        <h3 class="mb-1 text-xl font-black text-white">Your Balance is GH₵ {{ number_format(auth()->user()->balance, 2) }}</h3>
                        <p class="text-sm font-semibold text-white">Load more to start purchasing data packages</p>
                    </div>
                </div>
                <div class="flex flex-col justify-center items-center space-y-2 md:space-y-0 md:flex-row md:space-x-2">
                    <!-- Action Button -->
                    <a href="/load-wallet" class="inline-flex flex-shrink-0 items-center px-6 py-3 text-base font-bold rounded-xl shadow-lg transition-all duration-300 transform bg-primary-variant text-white hover:scale-105 hover:shadow-2xl hover:-translate-y-1 active:scale-95">
                        <i class="mr-2 text-lg ri-add-circle-line"></i> Load Wallet Now
                    </a>
                    <a href="/claim-topup" class="inline-flex flex-shrink-0 items-center px-6 py-3 text-base font-bold rounded-xl shadow-lg transition-all duration-300 transform bg-primary-variant text-white hover:scale-105 hover:shadow-2xl hover:-translate-y-1 active:scale-95">
                        <i class="mr-2 text-lg ri-add-circle-line"></i> Manual Loading
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div wire:snapshot="{&quot;data&quot;:{&quot;todaysData&quot;:0,&quot;totalPaidToday&quot;:0,&quot;todaysOrders&quot;:0,&quot;balances&quot;:&quot;50889.530000001&quot;,&quot;wallet_balance&quot;:0,&quot;orderStats&quot;:[{&quot;total_orders&quot;:0,&quot;pending_count&quot;:0,&quot;pending_amount&quot;:0,&quot;pending_capacity&quot;:0,&quot;processing_count&quot;:0,&quot;processing_amount&quot;:0,&quot;processing_capacity&quot;:0,&quot;completed_count&quot;:0,&quot;completed_amount&quot;:0,&quot;completed_capacity&quot;:0,&quot;canceled_count&quot;:0,&quot;canceled_amount&quot;:0,&quot;canceled_capacity&quot;:0,&quot;total_paid&quot;:0,&quot;total_capacity&quot;:0},{&quot;s&quot;:&quot;std&quot;}]},&quot;memo&quot;:{&quot;id&quot;:&quot;X28iJEFlnwIZ82RTG4tX&quot;,&quot;name&quot;:&quot;dashboard.include.order-statistics&quot;,&quot;path&quot;:&quot;dashboard&quot;,&quot;method&quot;:&quot;GET&quot;,&quot;children&quot;:[],&quot;scripts&quot;:[],&quot;assets&quot;:[],&quot;errors&quot;:[],&quot;locale&quot;:&quot;en&quot;},&quot;checksum&quot;:&quot;349d6074f6a231ba875405e367e4ba8c2e7ae257e693dc6d277c2e9861f748d0&quot;}" wire:effects="[]" wire:id="X28iJEFlnwIZ82RTG4tX">
        <!-- Stats Overview Cards -->
        <div class="grid grid-cols-3 gap-3 mb-6 md:grid-cols-3 lg:grid-cols-3">
            <div class="p-6 rounded-xl bg-primary-variant">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-xs font-semibold text-white md:text-sm">Wallet Balance</p>
                        <h3 class="mt-1 text-lg font-bold text-white md:text-2xl">GH₵ {{ number_format(auth()->user()->balance, 2) }} </h3>
                    </div>
                    <div class="hidden p-3 rounded-lg bg-primary md:block">
                        <i class="text-2xl text-white ri-wallet-fill"></i>
                    </div>
                </div>
            </div>
            
            <div class="p-6 rounded-xl bg-primary-variant">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-xs font-semibold text-white md:text-sm">Orders Today</p>
                        <h3 class="mt-1 text-lg font-bold text-white md:text-2xl"> {{ $totalOrdersToday }}</h3>
                    </div>
                    <div class="hidden p-3 rounded-lg bg-primary md:block">
                        <i class="text-2xl text-white ri-shopping-cart-fill"></i>
                    </div>
                </div>
            </div>
            <div class="p-6 rounded-xl bg-primary-variant">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-xs font-semibold text-white md:text-sm">Amount Spent Today</p>
                        <h3 class="mt-1 text-lg font-bold text-white md:text-2xl">GH₵ {{ number_format($todayAmount, 2) }}</h3>
                    </div>
                    <div class="hidden p-3 rounded-lg bg-primary md:block">
                        <i class="text-2xl text-white ri-money-dollar-circle-fill"></i>
                    </div>
                </div>
            </div><!--
            <div class="p-6 rounded-xl bg-primary-variant">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-xs font-semibold text-white md:text-sm">Bundle Today</p>
                        <h3 class="mt-1 text-lg font-bold text-white md:text-2xl">{{ $todayBundles }} GB</h3>
                    </div>
                    <div class="hidden p-3 rounded-lg bg-primary md:block">
                        <i class="text-2xl text-white ri-database-2-fill"></i>
                    </div>
                </div>
            </div>-->
        </div>
    </div>
    
    <!-- Data Packages Section -->
    <!-- Data Packages Section -->
<div class="mb-6">
    <div class="p-6 rounded-2xl bg-white shadow-lg border border-gray-200">
        <h2 class="text-xl font-bold text-gray-800 mb-2">Data Packages</h2>
        <p class="text-gray-600 mb-6">Select a network and choose your preferred data bundle.</p>

        <div>
            <!-- Network Selection Buttons - 3 buttons now -->
            <div class="grid grid-cols-1 gap-4 mb-8 md:grid-cols-3">
                <!-- MTN Button -->
                <button
                    @click="selectedNetwork = 'mtn'"
                    :class="selectedNetwork === 'mtn' ? 'border-yellow-500 bg-yellow-50 shadow-lg' : 'border-gray-300 hover:border-yellow-500'"
                    class="flex flex-col items-center p-4 rounded-xl border transition-all duration-200"
                >
                    <i class="ri-signal-tower-line text-4xl text-yellow-600 mb-2"></i>
                    <span class="font-semibold text-gray-800">MTN</span>
                </button>

                <!-- Telecel Button -->
                <button
                    @click="selectedNetwork = 'telecel'"
                    :class="selectedNetwork === 'telecel' ? 'border-red-500 bg-red-50 shadow-lg' : 'border-gray-300 hover:border-red-500'"
                    class="flex flex-col items-center p-4 rounded-xl border transition-all duration-200"
                >
                    <i class="ri-signal-tower-line text-4xl text-red-600 mb-2"></i>
                    <span class="font-semibold text-gray-800">Telecel</span>
                </button>

                <!-- AirtelTigo Button -->
                <button
                    @click="selectedNetwork = 'airteltigo'"
                    :class="selectedNetwork === 'airteltigo' ? 'border-blue-500 bg-blue-50 shadow-lg' : 'border-gray-300 hover:border-blue-500'"
                    class="flex flex-col items-center p-4 rounded-xl border transition-all duration-200"
                >
                    <i class="ri-signal-tower-line text-4xl text-blue-600 mb-2"></i>
                    <span class="font-semibold text-gray-800">AirtelTigo</span>
                </button>
            </div>

            <!-- Network Indicator -->
            <div
                class="mb-6 p-4 rounded-lg text-center font-bold text-lg uppercase"
                :class="{
                    'bg-yellow-100 text-yellow-800': selectedNetwork === 'mtn',
                    'bg-red-100 text-red-800': selectedNetwork === 'telecel',
                    'bg-blue-100 text-blue-800': selectedNetwork === 'airteltigo'
                }"
            >
                <span x-text="networkName"></span> DATA BUNDLES
            </div>

            <!-- Bundles Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <template x-for="bundle in currentBundles" :key="bundle.id">
                    <div
                        class="rounded-xl border p-5 transition-all duration-300 hover:shadow-lg cursor-pointer"
                        :class="[bgColor, borderColor]"
                        @click="openBundleModal(bundle)"
                    >
                        <!-- Bundle Size -->
                        <div class="mb-4">
                            <h3 class="text-2xl font-bold text-gray-800" x-text="bundle.size"></h3>
                        </div>

                        <!-- Horizontal Line -->
                        <div class="h-px bg-gray-300 mb-4"></div>

                        <!-- Price -->
                        <div class="mb-4">
                            <p class="text-3xl font-bold"
                                :class="textColor"
                                x-text="bundle.price"
                            ></p>
                        </div>

                        <!-- Volume - Uncomment if you want to show volume/GB info on the card
                        <div class="mb-6">
                            <p class="text-sm text-gray-600 flex items-center">
                                <i class="ri-database-2-line mr-2"></i>
                                <span x-text="'Volume: ' + (bundle.volume || bundle.size || 'N/A')"></span>
                            </p>
                        </div> -->

                        <!-- Buy Now Button -->
                        <button
                            class="w-full py-3 rounded-lg font-semibold text-white transition-all duration-300 hover:opacity-90 hover:scale-[1.02]"
                            :class="buttonColor"
                        >
                            <i class="ri-shopping-cart-2-line mr-2"></i>
                            BUY NOW
                        </button>
                    </div>
                </template>
            </div>

            <!-- No Bundles Message -->
            <div
                x-show="currentBundles.length === 0"
                class="text-center py-10 text-gray-500"
            >
                <i class="ri-inbox-line text-5xl mb-4"></i>
                <p class="text-lg">Bundles loading please wait....</p>
            </div>
        </div>
    </div>
</div>
    
    <!-- ============ BUNDLE PURCHASE MODAL (MUST BE INSIDE x-data SCOPE) ============ -->
    <div x-show="showBundleModal" x-cloak 
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
         style="display: none;"> <!-- Added inline style for x-cloak -->
        
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" 
             @click="closeBundleModal()"></div>
        
        <!-- Modal Content -->
        <div class="relative w-full max-w-md z-[10000]"
             @click.outside="closeBundleModal()">
            
            <!-- Modal Card -->
            <div class="overflow-hidden rounded-2xl shadow-2xl" 
                 :class="[modalBgColor, modalBorderColor, 'border']">
                
                <!-- Modal Header -->
                <div class="p-6 text-center" :class="modalHeaderBgColor">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold" :class="modalHeaderTextColor" 
                            x-text="(selectedNetworkName || '') + ' DATA BUNDLE'"></h3>
                        <button @click="closeBundleModal()" 
                                type="button"
                                class="p-2 rounded-full hover:bg-white/20 transition-colors">
                            <i class="ri-close-line text-xl" :class="modalHeaderTextColor"></i>
                        </button>
                    </div>

                    <!-- Bundle Size -->
                    <div class="mb-2">
                        <h2 class="text-4xl font-black" :class="modalHeaderTextColor" 
                            x-text="selectedBundle?.size || 'N/A'"></h2>
                    </div>

                    <!-- Delivery Info 
                    <div class="mb-4">
                        <p class="text-sm font-medium" :class="modalHeaderTextColor">
                            <i class="ri-time-line mr-1"></i>
                            Delivery: <span x-text="selectedBundle?.delivery || '5-30 minutes'"></span>
                        </p>
                    </div> -->

                    <!-- Price -->
                    <div class="mb-2">
                        <p class="text-3xl font-black" :class="modalHeaderTextColor" 
                           x-text="'Price: ' + (selectedBundle?.price || '₵ 0.00')"></p>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-6 bg-white">
                    <!-- Warning Message -->
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-start">
                            <i class="ri-error-warning-line text-red-600 mt-0.5 mr-2"></i>
                            <div>
                                <p class="text-sm font-medium text-red-800">
                                    Please double-check the phone number. We are not responsible for mistakes.
                                </p>
                                <p class="text-xs text-red-600 mt-1">
                                    Such mistakes are not refundable. Also, broadband and turbonet SIMs are not supported.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Recipient Phone Number Input -->
                    <div class="mb-6">
                        <label class="block mb-2 text-sm font-semibold text-gray-700">
                            RECIPIENT PHONE NUMBER
                        </label>
                        <div class="relative">
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                <span class="text-gray-500">+233</span>
                            </div>
                            <input
                                type="text"
                                x-model="recipientNumber"
                                @input="formatPhoneNumber($event)"
                                placeholder="0241234567"
                                maxlength="10"
                                class="w-full pl-16 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                                :class="selectedNetwork === 'mtn' ? 'focus:ring-yellow-500' : selectedNetwork === 'telecel' ? 'focus:ring-red-500' : selectedNetwork === 'airtel-bigtime' ? 'focus:ring-blue-500' : 'focus:ring-purple-500'"
                            />
                        </div>
                        <p class="mt-1 text-xs text-gray-500">
                            Enter phone number without country code (e.g., 0241234567)
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <button
                        @click="submitBundleOrder()"
                        :disabled="isLoading"
                        type="button"
                        class="w-full py-3 rounded-lg font-semibold text-white transition-all duration-300 hover:opacity-90 disabled:opacity-70 disabled:cursor-not-allowed"
                        :class="modalButtonColor"
                    >
                        <template x-if="!isLoading">
                            <span class="flex justify-center items-center">
                                <i class="ri-shopping-cart-2-line mr-2"></i>
                                PURCHASE BUNDLE FOR <span class="ml-1" x-text="selectedBundle?.price || '₵ 0.00'"></span>
                            </span>
                        </template>
                        <template x-if="isLoading">
                            <span class="flex justify-center items-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Processing...
                            </span>
                        </template>
                    </button>

                    <!-- Cancel Button -->
                    <button
                        @click="closeBundleModal()"
                        type="button"
                        class="w-full mt-3 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors"
                    >
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- ============ END MODAL ============ -->

</div>
<!-- ============ END OF x-data SCOPE ============ -->

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('packagesApp', () => ({
        // State properties
        showBundleModal: false,
        selectedBundle: null,
        selectedNetworkName: '',
        recipientNumber: '',
        isLoading: false,
        
        // Network packages (loaded from API)
        mtnBundles: [],
        telecelBundles: [],
        airteltigoBundles: [], // Changed from airtelBundles to airteltigoBundles
        
        // Loading states
        isLoadingBundles: false,
        loadError: null,
        
        // Current selection
        selectedNetwork: 'mtn',
        
        // Initialize and load packages
        async init() {
            console.log('Initializing packages app...');
            await this.loadAllPackages();
            this.checkUrlNetwork();
        },
        
        // Load all packages from API
        async loadAllPackages() {
            this.isLoadingBundles = true;
            this.loadError = null;
            
            console.log('Loading packages from API...');
            
            try {
                // Load packages for each network
                await this.loadNetworkPackagesWithFallback('mtn');
                await this.loadNetworkPackagesWithFallback('telecel');
                await this.loadNetworkPackagesWithFallback('airteltigo');
                
                console.log('All packages loaded summary:', {
                    mtn: this.mtnBundles.length,
                    telecel: this.telecelBundles.length,
                    airteltigo: this.airteltigoBundles.length
                });
                
            } catch (error) {
                console.error('Error loading packages:', error);
                this.loadError = 'Failed to load packages. Please try again.';
            } finally {
                this.isLoadingBundles = false;
            }
        },
        
        // Try multiple endpoint formats
        async loadNetworkPackagesWithFallback(network) {
            const endpoints = [
                `/api/data-packages/${network}`,
                `/api/data-packages/${network.toUpperCase()}`,
                `/api/data-packages/${network.toLowerCase()}`,
            ].filter(url => url);
            
            console.log(`Trying endpoints for ${network}:`, endpoints);
            
            for (const endpoint of endpoints) {
                try {
                    const packages = await this.fetchPackagesFromEndpoint(endpoint);
                    if (packages.length > 0) {
                        console.log(`Successfully loaded ${packages.length} packages for ${network} from ${endpoint}`);
                        this.setNetworkPackages(network, packages);
                        return; // Success, exit loop
                    }
                } catch (error) {
                    console.log(`Endpoint ${endpoint} failed for ${network}:`, error.message);
                    continue; // Try next endpoint
                }
            }
            
            console.log(`No packages found for ${network} after trying all endpoints`);
            this.setNetworkPackages(network, []); // Set empty array
        },
        
        // Fetch packages from a specific endpoint
        async fetchPackagesFromEndpoint(endpoint) {
            console.log(`Fetching from: ${endpoint}`);
            const response = await fetch(endpoint);
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status} - ${response.statusText}`);
            }
            
            const data = await response.json();
            console.log(`Response from ${endpoint}:`, data);
            
            // Handle different API response structures
            return data.data || data.packages || data.bundles || data || [];
        },
        
        // Set packages for a specific network
        setNetworkPackages(network, packages) {
            const formattedPackages = this.formatPackages(packages);
            
            switch(network) {
                case 'mtn':
                    this.mtnBundles = formattedPackages;
                    break;
                case 'telecel':
                    this.telecelBundles = formattedPackages;
                    break;
                case 'airteltigo':
                    this.airteltigoBundles = formattedPackages;
                    break;
            }
        },

        // Format packages from API response
        formatPackages(packages) {
            if (!Array.isArray(packages)) {
                console.warn('Packages is not an array:', packages);
                return [];
            }
            
            return packages.map((pkg, index) => {
                // Try to extract size and price from different field names
                const size = pkg.size || pkg.name || pkg.package_name || `Bundle ${index + 1}`;
                const price = pkg.price || pkg.amount || pkg.cost || 0;
                const delivery = pkg.delivery_time || pkg.delivery || '5-30 minutes';
                const name = pkg.name || pkg.package_name || size;
                
                return {
                    id: `db_${pkg.id || index}_${Date.now()}`,
                    db_id: pkg.id || null,
                    size: size,
                    price: `₵ ${parseFloat(price).toFixed(2)}`,
                    volume: pkg.volume || pkg.data_volume || pkg.bundle_volume || size, 
                    name: name,
                    description: pkg.description || '',
                    validity: pkg.validity || '',
                    category: pkg.category || pkg.type || ''
                };
            }).filter(pkg => {
                // Filter out invalid packages
                const hasPrice = parseFloat(pkg.price.replace(/[^0-9.]/g, '')) > 0;
                const hasSize = pkg.size && pkg.size !== 'N/A';
                return hasPrice && hasSize;
            });
        },

        // Computed properties
        get currentBundles() {
            let bundles = [];
            
            switch(this.selectedNetwork) {
                case 'mtn':
                    bundles = this.mtnBundles;
                    break;
                case 'telecel':
                    bundles = this.telecelBundles;
                    break;
                case 'airteltigo':
                    bundles = this.airteltigoBundles;
                    break;
                default:
                    bundles = [];
            }
            
            console.log(`Current ${this.selectedNetwork} bundles:`, bundles.length);
            return bundles;
        },

        get hasBundles() {
            return this.currentBundles.length > 0;
        },

        get bgColor() {
            if (this.selectedNetwork === 'mtn') return 'bg-yellow-50';
            if (this.selectedNetwork === 'telecel') return 'bg-red-50';
            if (this.selectedNetwork === 'airteltigo') return 'bg-blue-50';
            return '';
        },

        get borderColor() {
            if (this.selectedNetwork === 'mtn') return 'border-yellow-200';
            if (this.selectedNetwork === 'telecel') return 'border-red-200';
            if (this.selectedNetwork === 'airteltigo') return 'border-blue-200';
            return '';
        },

        get buttonColor() {
            if (this.selectedNetwork === 'mtn') return 'bg-yellow-600 hover:bg-yellow-700';
            if (this.selectedNetwork === 'telecel') return 'bg-red-600 hover:bg-red-700';
            if (this.selectedNetwork === 'airteltigo') return 'bg-blue-600 hover:bg-blue-700';
            return '';
        },

        get textColor() {
            if (this.selectedNetwork === 'mtn') return 'text-yellow-700';
            if (this.selectedNetwork === 'telecel') return 'text-red-700';
            if (this.selectedNetwork === 'airteltigo') return 'text-blue-700';
            return '';
        },

        get networkName() {
            if (this.selectedNetwork === 'mtn') return 'MTN';
            if (this.selectedNetwork === 'telecel') return 'TELECEL';
            if (this.selectedNetwork === 'airteltigo') return 'AIRTELTIGO';
            return '';
        },

        get modalBgColor() {
            if (this.selectedNetwork === 'mtn') return 'bg-yellow-50';
            if (this.selectedNetwork === 'telecel') return 'bg-red-50';
            if (this.selectedNetwork === 'airteltigo') return 'bg-blue-50';
            return '';
        },

        get modalBorderColor() {
            if (this.selectedNetwork === 'mtn') return 'border-yellow-300';
            if (this.selectedNetwork === 'telecel') return 'border-red-300';
            if (this.selectedNetwork === 'airteltigo') return 'border-blue-300';
            return '';
        },

        get modalHeaderBgColor() {
            if (this.selectedNetwork === 'mtn') return 'bg-yellow-100';
            if (this.selectedNetwork === 'telecel') return 'bg-red-100';
            if (this.selectedNetwork === 'airteltigo') return 'bg-blue-100';
            return '';
        },

        get modalHeaderTextColor() {
            if (this.selectedNetwork === 'mtn') return 'text-yellow-800';
            if (this.selectedNetwork === 'telecel') return 'text-red-800';
            if (this.selectedNetwork === 'airteltigo') return 'text-blue-800';
            return '';
        },

        get modalButtonColor() {
            if (this.selectedNetwork === 'mtn') return 'bg-yellow-600 hover:bg-yellow-700';
            if (this.selectedNetwork === 'telecel') return 'bg-red-600 hover:bg-red-700';
            if (this.selectedNetwork === 'airteltigo') return 'bg-blue-600 hover:bg-blue-700';
            return '';
        },

        // Methods
        openBundleModal(bundle) {
            console.log('=== OPENING MODAL ===');
            console.log('Bundle data:', bundle);
            console.log('Current showBundleModal before:', this.showBundleModal);
            
            if (!bundle) {
                console.error('No bundle provided');
                return;
            }
            
            // Set the bundle data first
            this.selectedBundle = { ...bundle };
            this.selectedNetworkName = this.networkName;
            this.recipientNumber = '';
            
            // Then show the modal
            this.showBundleModal = true;
            
            console.log('showBundleModal after:', this.showBundleModal);
        },

        closeBundleModal() {
            console.log('Closing modal');
            this.showBundleModal = false;
            // Small delay before clearing bundle to avoid flicker
            setTimeout(() => {
                this.selectedBundle = null;
                this.selectedNetworkName = '';
                this.recipientNumber = '';
                this.isLoading = false;
            }, 300);
        },

        submitBundleOrder() {
            console.log('Submitting order for bundle:', this.selectedBundle);
            
            if (!this.selectedBundle) {
                alert('No bundle selected');
                return;
            }

            if (!this.recipientNumber.trim()) {
                alert('Please enter a recipient phone number');
                return;
            }

            // Validate Ghana phone number format
            const phoneRegex = /^(0[235][0-9]{8})$/;
            if (!phoneRegex.test(this.recipientNumber)) {
                alert('Please enter a valid Ghana phone number (e.g., 0241234567)');
                return;
            }

            this.isLoading = true;

            // Parse price (remove non-numeric except decimal)
            const priceValue = parseFloat(this.selectedBundle.price.replace(/[^0-9.]/g, ''));

            // Get the actual database ID if available
            const packageId = this.selectedBundle.db_id || this.selectedBundle.id;

            console.log('Submitting order with data:', {
                package_id: packageId,
                network: this.selectedNetwork,
                size: this.selectedBundle.size,
                price: priceValue,
                recipient_number: this.recipientNumber,
                package_name: this.selectedBundle.name
            });

            // Real API call to create order and update cart
            fetch('/orders', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    package_id: packageId,
                    network: this.selectedNetwork,
                    size: this.selectedBundle.size,
                    price: priceValue,
                    volume: this.selectedBundle.volume || this.selectedBundle.size,
                    recipient_number: this.recipientNumber,
                    package_name: this.selectedBundle.name
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log('Order response:', data);
                if (data.success) {
                    // Show success message
                    if (typeof flasher !== 'undefined') {
                        flasher.success(data.message);
                    } else {
                        alert(data.message);
                    }

                    // Update cart badge
                    this.updateCartBadge(data.cart_count);

                    this.closeBundleModal();

                    // Redirect to cart page if needed
                    if (data.redirect_to_cart) {
                        setTimeout(() => {
                            window.location.href = '/cart';
                        }, 1000);
                    }
                } else {
                    alert(data.message || 'An error occurred. Please try again.');
                }
                this.isLoading = false;
            })
            .catch(error => {
                console.error('Error submitting order:', error);
                alert('An error occurred while processing your order. Please try again.');
                this.isLoading = false;
            });
        },

        updateCartBadge(count) {
            // Update cart badge
            const cartBadge = document.querySelector('.cart-badge');
            if (cartBadge) {
                cartBadge.textContent = count;
                cartBadge.classList.remove('hidden');
            }

            // Update mobile cart badge
            const mobileCartBadge = document.querySelector('.cart-badge-mobile');
            if (mobileCartBadge) {
                mobileCartBadge.textContent = count;
                mobileCartBadge.classList.remove('hidden');
            }
        },

        formatPhoneNumber(event) {
            let value = event.target.value.replace(/\D/g, '');
            if (value.length > 10) value = value.substring(0, 10);
            this.recipientNumber = value;
        },

        // Optional: Auto-select network from URL parameter
        checkUrlNetwork() {
            const urlParams = new URLSearchParams(window.location.search);
            const network = urlParams.get('network');
            if (network && ['mtn', 'telecel', 'airteltigo'].includes(network)) {
                this.selectedNetwork = network;
                console.log('Selected network from URL:', network);
            }
        },

        // Refresh packages
        async refreshPackages() {
            console.log('Refreshing packages...');
            await this.loadAllPackages();
        },
        
        // Debug method to force open modal
        debugOpenModal() {
            if (this.currentBundles.length > 0) {
                this.openBundleModal(this.currentBundles[0]);
                console.log('Debug: Modal opened via debug function');
            } else {
                alert('No bundles available to test modal');
            }
        }
    }));
});
</script>

@endsection
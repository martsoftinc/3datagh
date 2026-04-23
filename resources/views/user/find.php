<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="Diakonet Solutions" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <meta name="csrf-token" content="FJXvV3mAPluhZmyADjpEo2Q5KuO2apOEsku2jSXw">
  <!-- PWA -->
  <meta name="theme-color" content="#002c5f" />
  <link rel="apple-touch-icon" href="https://godlydatagh.com/logo.png">
  <title>GodlyDataGH | Packages</title>

  <!-- Tailwind CSS CDN with Custom Config -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#002c5f',
            'primary-variant': '#1e3a8a', // Assumed variant based on usage (darker blue for backgrounds/text)
          },
          animation: {
            'bounce-slow': 'bounce 3s infinite',
          }
        }
      }
    }
  </script>

  <!-- Alpine.js CDN -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <!-- Custom CSS (Livewire, Scrollbars, Animations, Loader) -->
  <style>
    /* Livewire Styles (copied from original) */
    [wire\:loading], [wire\:loading\.delay], [wire\:loading\.inline-block], [wire\:loading\.inline], [wire\:loading\.block], [wire\:loading\.flex], [wire\:loading\.table], [wire\:loading\.grid], [wire\:loading\.inline-flex] { display: none; }
    [wire\:loading\.delay\.none], [wire\:loading\.delay\.shortest], [wire\:loading\.delay\.shorter], [wire\:loading\.delay\.short], [wire\:loading\.delay\.default], [wire\:loading\.delay\.long], [wire\:loading\.delay\.longer], [wire\:loading\.delay\.longest] { display: none; }
    [wire\:offline] { display: none; }
    [wire\:dirty]:not(textarea):not(input):not(select) { display: none; }
    :root { --livewire-progress-bar-color: #2299dd; }
    [x-cloak] { display: none !important; }
    [wire\:cloak] { display: none !important; }

    /* Custom Scrollbar */
    .scrollbar-thin::-webkit-scrollbar { width: 4px; height: 4px; }
    .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
    .scrollbar-thin::-webkit-scrollbar-thumb { background-color: rgba(255, 255, 255, 0.1); border-radius: 2px; }
    .scrollbar-thin::-webkit-scrollbar-thumb:hover { background-color: rgba(255, 255, 255, 0.2); }

    /* Custom Loader Styles */
    .light-rays {
      position: absolute;
      top: 50%;
      left: 50%;
      width: 400px;
      height: 400px;
      transform: translate(-50%, -50%);
      background: conic-gradient(from 0deg, transparent 0deg, rgba(0, 44, 95, 0.1) 180deg, transparent 360deg);
      border-radius: 50%;
      animation: rotate 10s linear infinite;
      z-index: 1;
    }
    @keyframes rotate {
      0% { transform: translate(-50%, -50%) rotate(0deg); }
      100% { transform: translate(-50%, -50%) rotate(360deg); }
    }

    .divine-glow {
      position: absolute;
      top: 50%;
      left: 50%;
      width: 300px;
      height: 300px;
      transform: translate(-50%, -50%);
      background: radial-gradient(circle at center, rgba(0, 44, 95, 0.4) 0%, transparent 70%);
      border-radius: 50%;
      animation: pulse 2s ease-in-out infinite alternate;
      z-index: 2;
    }
    @keyframes pulse {
      from { opacity: 0.5; transform: translate(-50%, -50%) scale(1); }
      to { opacity: 1; transform: translate(-50%, -50%) scale(1.2); }
    }

    .godly-loader {
      position: relative;
      width: 120px;
      height: 120px;
      margin: 0 auto;
      z-index: 3;
    }
    .godly-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-size: 1.5rem;
      font-weight: bold;
      background: linear-gradient(to right, #002c5f, #3b82f6);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      color: #002c5f; /* Fallback */
    }

    /* Additional custom animations if needed */
    @keyframes bounce {
      0%, 100% { transform: translateY(-25%); animation-timing-function: cubic-bezier(0.8, 0, 1, 1); }
      50% { transform: none; animation-timing-function: cubic-bezier(0, 0, 0.2, 1); }
    }
  </style>

  <!-- Flasher JS (kept as-is) -->
  <script type="text/javascript" class="flasher-js" nonce='0cf025ff2cb30b394beda16322c2f731'>
    (function(window, document) {
      const merge = (first, second) => {
        if (Array.isArray(first) && Array.isArray(second)) {
          return [...first, ...second.filter(item => !first.includes(item))];
        }
        if (typeof first === 'object' && typeof second === 'object') {
          for (const [key, value] of Object.entries(second)) {
            first[key] = key in first ? { ...first[key], ...value } : value;
          }
          return first;
        }
        return undefined;
      };
      const mergeOptions = (...options) => {
        const result = {};
        options.forEach(option => {
          Object.entries(option).forEach(([key, value]) => {
            result[key] = key in result ? merge(result[key], value) : value;
          });
        });
        return result;
      };
      const renderCallback = (options) => {
        if(!window.flasher) {
          throw new Error('Flasher is not loaded');
        }
        window.flasher.render(options);
      };
      const render = (options) => {
        if (options instanceof Event) {
          options = options.detail;
        }
        if (['interactive', 'complete'].includes(document.readyState)) {
          renderCallback(options);
        } else {
          document.addEventListener('DOMContentLoaded', () => renderCallback(options));
        }
      };
      const addScriptAndRender = (options) => {
        const mainScript = '/vendor/flasher/flasher.min.js?id=9a255a6680873c0d5fc3d394a2ba3195';
        if (window.flasher || !mainScript || document.querySelector('script[src="' + mainScript + '"]')) {
          render(options);
        } else {
          const tag = document.createElement('script');
          tag.src = mainScript;
          tag.type = 'text/javascript';
          tag.setAttribute('nonce', '0cf025ff2cb30b394beda16322c2f731');
          tag.onload = () => render(options);
          document.head.appendChild(tag);
        }
      };
      const addRenderListener = () => {
        if (1 === document.querySelectorAll('script.flasher-js').length) {
          document.addEventListener('flasher:render', render);
        }
        document.addEventListener('livewire:navigating', () => {
          document.querySelectorAll('.fl-no-cache').forEach(el => el.remove());
        });
      };
      const options = [];
      options.push({"envelopes":[],"scripts":[],"styles":[],"options":[],"context":{"envelopes_only":false,"csp_script_nonce":"0cf025ff2cb30b394beda16322c2f731","csp_style_nonce":"7eb2a2371286f8a9310ad9ebc0bea6c4"}});
      /** {--FLASHER_REPLACE_ME--} **/
      addScriptAndRender(mergeOptions(...options));
      addRenderListener();
    })(window, document);
  </script>
  <script type="text/javascript" class="flasher-sweetalert-promise-js">
    window.addEventListener('flasher:sweetalert:promise', function (event) {
      if (typeof Livewire === 'undefined') {
        console.error('Livewire is not defined.');
        return;
      }
      const { detail } = event;
      const { envelope, promise } = detail;
      const { context } = envelope;
      if (!context.livewire?.id) {
        return;
      }
      const { livewire: { id: componentId } } = context;
      const component = Livewire.all().find(c => c.id === componentId);
      if (!component) {
        console.error('Livewire component not found');
        return;
      }
      const dispatchToLivewire = (eventName) => {
        Livewire.dispatchTo(component.name, eventName, { payload: detail });
      }
      dispatchToLivewire('sweetalert:event');
      promise.isConfirmed && dispatchToLivewire('sweetalert:confirmed');
      promise.isDenied && dispatchToLivewire('sweetalert:denied');
      promise.isDismissed && dispatchToLivewire('sweetalert:dismissed');
    }, false);
  </script>
</head>
<body x-cloak x-data="{ 
  openSidebar: window.innerWidth >= 768,
  showBundleModal: false,
  selectedBundle: null,
  selectedNetworkName: '',
  recipientNumber: '',
  isLoading: false,
  // Network bundles data
  mtnBundles: [
    { size: '1 GB', price: '₵ 4.5', delivery: '5-30 minutes', id: 'mtn1' },
    { size: '2 GB', price: '₵ 9.0', delivery: '5-30 minutes', id: 'mtn2' },
    { size: '3 GB', price: '₵ 13.50', delivery: '5-30 minutes', id: 'mtn3' },
    { size: '4 GB', price: '₵ 17.50', delivery: '5-30 minutes', id: 'mtn4' },
    { size: '5 GB', price: '₵ 22.5', delivery: '5-30 minutes', id: 'mtn5' },
    { size: '6 GB', price: '₵ 27.0', delivery: '5-30 minutes', id: 'mtn6' },
    { size: '8 GB', price: '₵ 35.0', delivery: '5-30 minutes', id: 'mtn7' },
    { size: '10 GB', price: '₵ 42.0', delivery: '5-30 minutes', id: 'mtn8' },
    { size: '15 GB', price: '₵ 63.0', delivery: '5-30 minutes', id: 'mtn9' },
    { size: '20 GB', price: '₵ 82.0', delivery: '5-30 minutes', id: 'mtn10' },
    { size: '25 GB', price: '₵ 100', delivery: '5-30 minutes', id: 'mtn11' },
    { size: '30 GB', price: '₵ 120', delivery: '5-30 minutes', id: 'mtn12' },
    { size: '40 GB', price: '₵ 157', delivery: '5-30 minutes', id: 'mtn13' },
    { size: '50 GB', price: '₵ 196', delivery: '5-30 minutes', id: 'mtn14' }
  ],
  telecelBundles: [
    { size: '5 GB', price: '₵ 21', delivery: '5-30 minutes', id: 'tel1' },
    { size: '10 GB', price: '₵ 40', delivery: '5-30 minutes', id: 'tel2' },
    { size: '15 GB', price: '₵ 60', delivery: '5-30 minutes', id: 'tel3' },
    { size: '20 GB', price: '₵ 78', delivery: '5-30 minutes', id: 'tel4' },
    { size: '30 GB', price: '₵ 112', delivery: '5-30 minutes', id: 'tel5' },
    { size: '40 GB', price: '₵ 147', delivery: '5-30 minutes', id: 'tel6' },
    { size: '50 GB', price: '₵ 182', delivery: '5-30 minutes', id: 'tel7' }
  ],
  airtelBigtimeBundles: [
    { size: '20 GB', price: '₵ 58', delivery: '5-30 minutes', id: 'airbt1' },
    { size: '30 GB', price: '₵ 75', delivery: '5-30 minutes', id: 'airbt2' },
    { size: '40 GB', price: '₵ 90', delivery: '5-30 minutes', id: 'airbt3' },
    { size: '50 GB', price: '₵ 100', delivery: '5-30 minutes', id: 'airbt4' },
    { size: '60 GB', price: '₵ 120', delivery: '5-30 minutes', id: 'airbt5' },
    { size: '80 GB', price: '₵ 140', delivery: '5-30 minutes', id: 'airbt6' },
    { size: '100 GB', price: '₵ 170', delivery: '5-30 minutes', id: 'airbt7' },
    { size: '200 GB', price: '₵ 200', delivery: '5-30 minutes', id: 'airbt8' }
  ],
  airtelIshareBundles: [
    { size: '2 GB', price: '₵ 8.0', delivery: '5-30 minutes', id: 'airis1' },
    { size: '3 GB', price: '₵ 12.0', delivery: '5-30 minutes', id: 'airis2' },
    { size: '4 GB', price: '₵ 16.10', delivery: '5-30 minutes', id: 'airis3' },
    { size: '5 GB', price: '₵ 21.0', delivery: '5-30 minutes', id: 'airis4' },
    { size: '6 GB', price: '₵ 25.0', delivery: '5-30 minutes', id: 'airis5' },
    { size: '7 GB', price: '₵ 28.0', delivery: '5-30 minutes', id: 'airis6' },
    { size: '8 GB', price: '₵ 32', delivery: '5-30 minutes', id: 'airis7' },
    { size: '9 GB', price: '₵ 36', delivery: '5-30 minutes', id: 'airis8' },
    { size: '10 GB', price: '₵ 38.50', delivery: '5-30 minutes', id: 'airis9' }
  ],
  // Current selection
  selectedNetwork: 'mtn',
  
  // Computed properties
  get currentBundles() {
    if (this.selectedNetwork === 'mtn') return this.mtnBundles;
    if (this.selectedNetwork === 'telecel') return this.telecelBundles;
    if (this.selectedNetwork === 'airtel-bigtime') return this.airtelBigtimeBundles;
    if (this.selectedNetwork === 'airtel-ishare') return this.airtelIshareBundles;
    return [];
  },
  get bgColor() {
    if (this.selectedNetwork === 'mtn') return 'bg-yellow-50';
    if (this.selectedNetwork === 'telecel') return 'bg-red-50';
    if (this.selectedNetwork === 'airtel-bigtime') return 'bg-blue-50';
    if (this.selectedNetwork === 'airtel-ishare') return 'bg-purple-50';
    return '';
  },
  get borderColor() {
    if (this.selectedNetwork === 'mtn') return 'border-yellow-200';
    if (this.selectedNetwork === 'telecel') return 'border-red-200';
    if (this.selectedNetwork === 'airtel-bigtime') return 'border-blue-200';
    if (this.selectedNetwork === 'airtel-ishare') return 'border-purple-200';
    return '';
  },
  get buttonColor() {
    if (this.selectedNetwork === 'mtn') return 'bg-yellow-600 hover:bg-yellow-700';
    if (this.selectedNetwork === 'telecel') return 'bg-red-600 hover:bg-red-700';
    if (this.selectedNetwork === 'airtel-bigtime') return 'bg-blue-600 hover:bg-blue-700';
    if (this.selectedNetwork === 'airtel-ishare') return 'bg-purple-600 hover:bg-purple-700';
    return '';
  },
  get textColor() {
    if (this.selectedNetwork === 'mtn') return 'text-yellow-700';
    if (this.selectedNetwork === 'telecel') return 'text-red-700';
    if (this.selectedNetwork === 'airtel-bigtime') return 'text-blue-700';
    if (this.selectedNetwork === 'airtel-ishare') return 'text-purple-700';
    return '';
  },
  get networkName() {
    if (this.selectedNetwork === 'mtn') return 'MTN';
    if (this.selectedNetwork === 'telecel') return 'TELECEL';
    if (this.selectedNetwork === 'airtel-bigtime') return 'AIRTEL BIGTIME';
    if (this.selectedNetwork === 'airtel-ishare') return 'AIRTEL iSHARE';
    return '';
  },
  get modalBgColor() {
    if (this.selectedNetwork === 'mtn') return 'bg-yellow-50';
    if (this.selectedNetwork === 'telecel') return 'bg-red-50';
    if (this.selectedNetwork === 'airtel-bigtime') return 'bg-blue-50';
    if (this.selectedNetwork === 'airtel-ishare') return 'bg-purple-50';
    return '';
  },
  get modalBorderColor() {
    if (this.selectedNetwork === 'mtn') return 'border-yellow-300';
    if (this.selectedNetwork === 'telecel') return 'border-red-300';
    if (this.selectedNetwork === 'airtel-bigtime') return 'border-blue-300';
    if (this.selectedNetwork === 'airtel-ishare') return 'border-purple-300';
    return '';
  },
  get modalHeaderBgColor() {
    if (this.selectedNetwork === 'mtn') return 'bg-yellow-100';
    if (this.selectedNetwork === 'telecel') return 'bg-red-100';
    if (this.selectedNetwork === 'airtel-bigtime') return 'bg-blue-100';
    if (this.selectedNetwork === 'airtel-ishare') return 'bg-purple-100';
    return '';
  },
  get modalHeaderTextColor() {
    if (this.selectedNetwork === 'mtn') return 'text-yellow-800';
    if (this.selectedNetwork === 'telecel') return 'text-red-800';
    if (this.selectedNetwork === 'airtel-bigtime') return 'text-blue-800';
    if (this.selectedNetwork === 'airtel-ishare') return 'text-purple-800';
    return '';
  },
  get modalButtonColor() {
    if (this.selectedNetwork === 'mtn') return 'bg-yellow-600 hover:bg-yellow-700';
    if (this.selectedNetwork === 'telecel') return 'bg-red-600 hover:bg-red-700';
    if (this.selectedNetwork === 'airtel-bigtime') return 'bg-blue-600 hover:bg-blue-700';
    if (this.selectedNetwork === 'airtel-ishare') return 'bg-purple-600 hover:bg-purple-700';
    return '';
  },
  
  // Methods
  openBundleModal(bundle) {
    this.selectedBundle = bundle;
    this.selectedNetworkName = this.networkName;
    this.showBundleModal = true;
    this.recipientNumber = '';
  },
  closeBundleModal() {
    this.showBundleModal = false;
    this.selectedBundle = null;
    this.recipientNumber = '';
    this.isLoading = false;
  },
  
  submitBundleOrder() {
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
    
    // Check if number is broadband/turbonet (not supported)
    const broadbandPrefixes = ['0244', '0245', '0246', '0247'];
    const prefix = this.recipientNumber.substring(0, 4);
    if (broadbandPrefixes.includes(prefix)) {
      alert('Broadband and turbonet SIMs are not supported.');
      return;
    }
    
    this.isLoading = true;
    
    // Extract numeric price from string like "₵ 4.50" or "GH₵ 4.50"
    const priceString = this.selectedBundle.price;
    const numericPrice = parseFloat(priceString.replace(/[^\d.]/g, ''));
    
    // Make API call to add to cart
    fetch('/cart/add', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({
        network: this.selectedNetwork,
        size: this.selectedBundle.size,
        price: numericPrice,
        recipient_number: this.recipientNumber
      })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Show success message
        alert(data.message || 'Bundle added to cart successfully!');
        
        // Update cart counter in header
        const cartBadge = document.querySelector('.cart-badge');
        if (cartBadge) {
          cartBadge.textContent = data.cart_count;
          cartBadge.classList.remove('hidden');
        }
        
        // Close modal
        this.closeBundleModal();
      } else {
        // Show validation errors or custom message
        if (data.errors) {
          const firstError = Object.values(data.errors)[0][0];
          alert(firstError);
        } else {
          alert(data.message || 'Failed to add to cart');
        }
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('An error occurred. Please try again.');
    })
    .finally(() => {
      this.isLoading = false;
    });
  },
  formatPhoneNumber(event) {
    let value = event.target.value.replace(/\D/g, '');
    if (value.length > 10) value = value.substring(0, 10);
    this.recipientNumber = value;
  }
}" class="flex w-full h-screen">
  <!-- Bundle Purchase Modal -->
  <div x-show="showBundleModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm transition-opacity" @click="closeBundleModal()"></div>
    
    <!-- Modal Container -->
    <div class="flex justify-center items-center p-4 min-h-screen">
      <!-- Modal Content -->
      <div 
        x-show="showBundleModal" 
        x-transition:enter="transition ease-out duration-300" 
        x-transition:enter-start="opacity-0 scale-95" 
        x-transition:enter-end="opacity-100 scale-100" 
        x-transition:leave="transition ease-in duration-200" 
        x-transition:leave-start="opacity-100 scale-100" 
        x-transition:leave-end="opacity-0 scale-95"
        class="relative w-full max-w-md"
      >
        <!-- Modal Card -->
        <div class="overflow-hidden rounded-2xl shadow-2xl" :class="[modalBgColor, modalBorderColor, 'border']">
          <!-- Modal Header -->
          <div class="p-6 text-center" :class="modalHeaderBgColor">
            <div class="flex justify-between items-center mb-4">
              <h3 class="text-xl font-bold" :class="modalHeaderTextColor" x-text="selectedNetworkName + ' NON-EXPIRY BUNDLE'"></h3>
              <button @click="closeBundleModal()" class="p-2 rounded-full hover:bg-white/20 transition-colors">
                <i class="ri-close-line text-xl" :class="modalHeaderTextColor"></i>
              </button>
            </div>
            
            <!-- Bundle Size -->
            <div class="mb-2">
              <h2 class="text-4xl font-black" :class="modalHeaderTextColor" x-text="selectedBundle?.size"></h2>
            </div>
            
            <!-- Delivery Info -->
            <div class="mb-4">
              <p class="text-sm font-medium" :class="modalHeaderTextColor">
                <i class="ri-time-line mr-1"></i>
                Delivery is <span x-text="selectedBundle?.delivery"></span>
              </p>
            </div>
            
            <!-- Price -->
            <div class="mb-2">
              <p class="text-3xl font-black" :class="modalHeaderTextColor" x-text="'Price: ' + selectedBundle?.price"></p>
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
              class="w-full py-3 rounded-lg font-semibold text-white transition-all duration-300 hover:opacity-90"
              :class="[modalButtonColor, isLoading ? 'opacity-70 cursor-not-allowed' : '']"
            >
              <template x-if="!isLoading">
                <span class="flex justify-center items-center">
                  <i class="ri-shopping-cart-2-line mr-2"></i>
                  PURCHASE BUNDLE FOR <span class="ml-1" x-text="selectedBundle?.price"></span>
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
              class="w-full mt-3 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 transition-colors"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Sidebar Container -->
  <div class="fixed z-40 h-screen">
    <!-- Mobile Overlay -->
    <div x-show.in.out.opacity="openSidebar" class="fixed inset-0 z-10 backdrop-blur-sm bg-black/50 lg:hidden" @click="openSidebar = false">
    </div>
    <!-- Sidebar -->
    <aside x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="flex fixed inset-y-0 left-0 z-20 flex-col w-72 h-screen transition-all duration-300 bg-black lg:static lg:z-auto" :class="{ '-translate-x-full lg:translate-x-0 lg:w-20': !openSidebar }">
      <!-- Sidebar Header -->
      <div class="flex justify-between items-center p-4 border-b border-white/20" :class="{ 'lg:justify-center': !openSidebar }">
        <div class="flex flex-col justify-center items-center space-y-4 w-full">
          <div class="flex flex-col p-3 space-y-1">
            <div class="flex justify-center items-center mx-auto w-6 h-6 md:w-16 md:h-16" :class="{ 'w-4 md:w-12 h-4 md:h-12': !openSidebar }">
              <span class="text-2xl font-bold tracking-wider text-transparent bg-clip-text bg-gradient-to-r to-yellow-500 from-primary md:text-6xl">GODLY</span>
            </div>
            <h6 class="font-bold text-center text-white uppercase">TVMALL2</h6>
          </div>
          <div class="flex flex-col justify-center items-center p-4 w-full rounded-xl backdrop-blur-sm transition-all duration-300 bg-white/5" :class="{ 'hidden': !openSidebar }">
            <div class="flex items-center space-x-2">
              <div class="overflow-hidden w-10 h-10 rounded-full bg-primary">
                <div class="flex justify-center items-center w-full h-full text-xl font-bold text-primary-variant"> m </div>
              </div>
              <div class="flex flex-col">
                <p class="text-sm font-medium text-white">martin</p>
                <span class="text-xs font-medium text-primary"> GD-366056 </span>
              </div>
            </div>
            <!-- Load Wallet Button -->
            <div class="mt-4 w-full">
              <a href="https://godlydatagh.com/load-wallet" class="flex justify-center items-center px-4 py-2 space-x-2 w-full text-sm font-medium rounded-xl transition-all duration-300 text-white bg-primary hover:bg-primary/80 hover:scale-105">
                <i class="ri-wallet-3-line"></i>
                <span>Load Wallet</span>
              </a>
              <div class="mt-2 text-center">
                <span class="text-xs font-medium text-white/60"> Balance: <span class="font-bold text-white">₵ 0.00</span> </span>
              </div>
            </div>
          </div>
        </div>
        <!-- Mobile Toggle Button -->
        <button @click="openSidebar = !openSidebar" class="p-2 rounded-lg transition-colors duration-200 lg:hidden hover:bg-white/10">
          <i class="w-6 h-6 text-white ri-close-line"></i>
        </button>
      </div>
      <!-- Menu Label -->
      <div class="px-6 py-4" :class="{ 'lg:hidden': !openSidebar }">
        <p class="text-sm font-medium tracking-wider uppercase text-white/60">Menu</p>
      </div>
      <!-- Sidebar Links -->
      <div class="overflow-y-auto flex-1 scrollbar-thin scrollbar-thumb-white/10 scrollbar-track-transparent">
        <nav class="flex-1 px-3">
          <ul class="space-y-1">
            <li>
              <div x-data="{ open: true, isActive: true }" @click="open = !open; $store.menu.setActive('Dashboard')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                <li>
                  <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('Home')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                    <a href="https://godlydatagh.com/packages" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 group" :class="{ 'text-white': open || isActive, 'text-white/80 hover:text-white': !open && !isActive }">
                      <i class="ri-red-packet-fill text-lg transition-transform duration-200 group-hover:scale-110"></i>
                      <span class="ml-3 transition-opacity duration-200" :class="{ 'lg:opacity-0': !openSidebar }"> Home </span>
                    </a>
                  </div>
                </li>
                <li>
                  <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('Wallet')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                    <li>
                      <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('Users')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                        <li>
                          <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('API Access')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                            <li>
                              <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('Orders')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                                <a href="https://godlydatagh.com/history" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 group" :class="{ 'text-white': open || isActive, 'text-white/80 hover:text-white': !open && !isActive }">
                                  <i class="ri-history-line text-lg transition-transform duration-200 group-hover:scale-110"></i>
                                  <span class="ml-3 transition-opacity duration-200" :class="{ 'lg:opacity-0': !openSidebar }"> Orders </span>
                                </a>
                              </div>
                            </li>
                            <li>
                              <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('History')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                                <li>
                                  <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('Complaints')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                                    <a href="https://godlydatagh.com/complaints" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 group" :class="{ 'text-white': open || isActive, 'text-white/80 hover:text-white': !open && !isActive }">
                                      <i class="ri-file-text-fill text-lg transition-transform duration-200 group-hover:scale-110"></i>
                                      <span class="ml-3 transition-opacity duration-200" :class="{ 'lg:opacity-0': !openSidebar }"> Complaints </span>
                                    </a>
                                  </div>
                                </li>
                                <li>
                                  <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('Transactions')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                                    <a href="https://godlydatagh.com/transactions" class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 group" :class="{ 'text-white': open || isActive, 'text-white/80 hover:text-white': !open && !isActive }">
                                      <i class="ri-wallet-fill text-lg transition-transform duration-200 group-hover:scale-110"></i>
                                      <span class="ml-3 transition-opacity duration-200" :class="{ 'lg:opacity-0': !openSidebar }"> Transactions </span>
                                    </a>
                                  </div>
                                </li>
                                <li>
                                  <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('Networks')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                                    <li>
                                      <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('Reports')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                                        <li>
                                          <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('Messaging')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                                            <li>
                                              <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('Notifications')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                                                <li>
                                                  <div x-data="{ open: false, isActive: false }" @click="open = !open; $store.menu.setActive('Settings')" :class="{ 'bg-white/10': open || isActive, 'hover:bg-white/10': !open && !isActive }" class="relative rounded-lg transition-colors duration-200">
                                                  </div>
                                                </li>
                                              </li>
                                            </li>
                                          </li>
                                        </li>
                                      </li>
                                    </li>
                                  </li>
                                </li>
                              </ul>
                            </nav>
                            <script>
                              document.addEventListener('alpine:init', () => {
                                Alpine.store('menu', {
                                  active: null,
                                  setActive(name) {
                                    this.active = name;
                                    document.querySelectorAll('[x-data]').forEach(item => {
                                      if (item.dataset.name !== name) {
                                        item.__x.$data.open = false;
                                      }
                                    });
                                  }
                                });
                              });
                            </script>
                          </div>
                          <!-- Sidebar Footer -->
                          <div class="p-4 border-t border-white/10">
                            <form action="https://godlydatagh.com/logout" method="post">
                              <input type="hidden" name="_token" value="FJXvV3mAPluhZmyADjpEo2Q5KuO2apOEsku2jSXw" autocomplete="off">
                              <button type="submit" class="flex justify-center items-center px-4 py-3 space-x-3 w-full text-sm font-medium rounded-lg transition-colors duration-200 text-white/80 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/20">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span :class="{ 'lg:hidden': !openSidebar }">Logout</span>
                              </button>
                            </form>
                          </div>
                        </aside>
                      </div>
                      <main class="flex flex-col w-full h-screen bg-white transition-all" :class="openSidebar ? 'md:ml-72 md:w-[calc(100%-288px)]' : 'md:w-full md:ml-20 ml-0'">
                        <header class="fixed top-0 right-0 z-10 flex-shrink-0 border-b-4 backdrop-blur-xl transition-all duration-500 bg-primary border-primary-variant/80" :class="openSidebar ? 'md:left-72' : 'md:left-20 left-0'">
                          <div class="flex justify-between items-center px-6 py-4">
                            <!-- Left Section: Mobile Menu Toggle -->
                            <div class="flex items-center space-x-4 md:hidden">
                              <!-- Mobile Menu Toggle -->
                              <button @click="openSidebar = !openSidebar" class="flex justify-center items-center w-10 h-10 rounded-xl transition-colors duration-200 bg-primary-variant hover:bg-primary-variant/90 md:hidden">
                                <i class="text-primary ri-menu-line"></i>
                              </button>
                            </div>
                            <!-- Center Section: Page Title -->
                            <div class="hidden items-center space-x-4 md:flex">
                              <!-- Page Icon -->
                              <div class="flex justify-center items-center w-10 h-10 rounded-xl bg-primary-variant">
                                <i class="text-lg text-primary ri-red-packet-fill"></i>
                              </div>
                              <!-- Page Title -->
                              <div class="hidden sm:block">
                                <h1 class="text-xl font-bold text-white">Packages</h1>
                                <p class="text-xs text-white/80">Dashboard</p>
                              </div>
                            </div>
                            <!-- Right Section: Actions -->
                            <div class="flex items-center space-x-3">
                              <!-- Cart Button -->
                              <div wire:snapshot="{&quot;data&quot;:{&quot;cartTotal&quot;:0},&quot;memo&quot;:{&quot;id&quot;:&quot;r3cl3rPWlx9tzDV5MHP0&quot;,&quot;name&quot;:&quot;cart-button&quot;,&quot;path&quot;:&quot;dashboard&quot;,&quot;method&quot;:&quot;GET&quot;,&quot;children&quot;:[],&quot;scripts&quot;:[],&quot;assets&quot;:[],&quot;errors&quot;:[],&quot;locale&quot;:&quot;en&quot;},&quot;checksum&quot;:&quot;2ae2fa6e47435abb072b543fae0a099281ab5f5f414b4177238c80c9c903b69c&quot;}" wire:effects="{&quot;listeners&quot;:[&quot;cartUpdated&quot;]}" wire:id="r3cl3rPWlx9tzDV5MHP0">
                                <a href="https://godlydatagh.com/cart" class="flex right-5 bottom-5 justify-center items-center p-1 w-14 h-14 rounded-full transition-all duration-300 text-primary-variant md:p-2 hover:bg-primary/90 hover:scale-105 relative">
                                  <div class="flex relative justify-center items-center">
                                    <!-- Cart Badge -->
                                    <span class="cart-badge absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">
                                      0
                                    </span>
                                    
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                    </svg>
                                  </div>
                                </a>
                              </div>
                              <!-- Load Wallet Button -->
                              <div class="flex flex-row items-center space-x-2">
                                <span class="inline-flex items-center py-2 font-bold rounded-lg text-white">
                                 <span class="text-white font-bold tracking-wide md:text-2xl">₵ 0.00</span>
                                </span>
                              </div>
                              <!-- Mobile Load Wallet Button -->
                              <!-- User Profile -->
                              <div class="relative" x-data="{ isOpen: false }">
                                <button @click="isOpen = !isOpen" class="flex items-center p-2 space-x-3 rounded-xl transition-all duration-300 bg-primary-variant hover:bg-primary-variant/90 group">
                                  <div class="flex justify-center items-center w-8 h-8 rounded-lg bg-primary">
                                    <span class="text-sm font-semibold text-primary-variant">m</span>
                                  </div>
                                  <div class="hidden text-left md:block">
                                    <p class="text-sm font-medium text-primary">martin</p>
                                    <p class="text-xs text-gray-400">Customer</p>
                                  </div>
                                  <i class="text-gray-400 group-hover:text-primary ri-arrow-down-s-line"></i>
                                </button>
                                <!-- Dropdown Menu -->
                                <div @click.away="isOpen = false" x-show="isOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95 -translate-y-2" x-transition:enter-end="opacity-100 transform scale-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform scale-100 translate-y-0" x-transition:leave-end="opacity-0 transform scale-95 -translate-y-2" class="overflow-hidden absolute right-0 mt-3 w-64 bg-white rounded-2xl shadow-2xl origin-top-right">
                                  <!-- User Info Header -->
                                  <div class="p-4 bg-primary-variant">
                                    <div class="flex items-center space-x-3">
                                      <div class="flex justify-center items-center w-12 h-12 rounded-xl bg-primary">
                                        <span class="text-sm font-bold md:text-base text-primary-variant">m</span>
                                      </div>
                                      <div>
                                        <h4 class="font-semibold text-primary">martin</h4>
                                        <p class="text-sm text-gray-400"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="f4999586809d9a92959d809cc4c4c3b49399959d98da979b99">[email&#160;protected]</a></p>
                                        <span class="inline-block px-2 py-1 mt-1 text-xs font-medium rounded-full bg-primary text-primary-variant"> Customer </span>
                                      </div>
                                    </div>
                                  </div>
                                  <!-- Menu Items -->
                                  <div class="p-2">
                                    <div wire:snapshot="{&quot;data&quot;:{&quot;authUser&quot;:[null,{&quot;class&quot;:&quot;App\\Models\\User&quot;,&quot;key&quot;:13012,&quot;s&quot;:&quot;mdl&quot;}]},&quot;memo&quot;:{&quot;id&quot;:&quot;vgqNtx2a4RjkuwrkQu13&quot;,&quot;name&quot;:&quot;include.account-options&quot;,&quot;path&quot;:&quot;dashboard&quot;,&quot;method&quot;:&quot;GET&quot;,&quot;children&quot;:[],&quot;scripts&quot;:[],&quot;assets&quot;:[],&quot;errors&quot;:[],&quot;locale&quot;:&quot;en&quot;},&quot;checksum&quot;:&quot;6a9b0120a5f8f033b5ed89d710edc7569387c261288b70647a3e80ebb23d6bcc&quot;}" wire:effects="[]" wire:id="vgqNtx2a4RjkuwrkQu13" class="space-y-2">
                                      <ul class="flex flex-col space-y=1">
                                        <li>
                                          <a href="/profile" class="flex items-center px-4 py-3 space-x-3 text-gray-700 rounded-xl transition-all duration-200 hover:bg-primary/10 hover:text-primary-variant group">
                                            <i class="text-lg text-gray-400 ri-user-line group-hover:text-primary"></i>
                                            <span class="font-medium">My Profile</span>
                                          </a>
                                        </li>
                                      </ul>
                                      <div class="pt-2 border-t border-gray-100">
                                        <form action="https://godlydatagh.com/logout" method="post" class="w-full">
                                          <input type="hidden" name="_token" value="FJXvV3mAPluhZmyADjpEo2Q5KuO2apOEsku2jSXw" autocomplete="off">
                                          <button type="submit" class="flex items-center px-4 py-3 space-x-3 w-full text-red-600 rounded-xl transition-all duration-200 hover:bg-red-50 group">
                                            <i class="text-lg ri-logout-box-line"></i>
                                            <span class="font-medium">Sign Out</span>
                                          </button>
                                        </form>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Bottom Border Animation -->
                      </header>
                      <div class="flex-grow mt-20 bg-white rounded-xl md:mt-20 h-[calc(100%-80px)] md:h-[calc(100%-80px)] overflow-y-auto pb-5 px-6">
                        <div class="pt-7 h-full">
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
                                  <button wire:click="showBecomeDealerModal" class="px-6 py-3 font-semibold text-white rounded-xl border shadow-lg backdrop-blur-sm transition-all duration-300 bg-white/20 hover:bg-white/30 border-white/30 ">
                                    <i class="mr-2 ri-user-star-line"></i> Become an Agent
                                  </button>
                                  <!-- Modal -->
                                  <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]-->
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
                                    <i class="text-3xl text-primary-variant ri-wallet-3-line"></i>
                                  </div>
                                  <div>
                                    <h3 class="mb-1 text-xl font-black text-white">Your Balance is GH₵0.00</h3>
                                    <p class="text-sm font-semibold text-white">Load more to start purchasing data packages</p>
                                  </div>
                                </div>
                                <div class="flex flex-col justify-center items-center space-y-2 md:space-y-0 md:flex-row md:space-x-2">
                                  <!-- Action Button -->
                                  <a href="https://godlydatagh.com/load-wallet" class="inline-flex flex-shrink-0 items-center px-6 py-3 text-base font-bold rounded-xl shadow-lg transition-all duration-300 transform bg-primary-variant text-white hover:scale-105 hover:shadow-2xl hover:-translate-y-1 active:scale-95">
                                    <i class="mr-2 text-lg ri-add-circle-line"></i> Load Wallet Now
                                  </a>
                                  <a href="https://godlydatagh.com/claim-topup" class="inline-flex flex-shrink-0 items-center px-6 py-3 text-base font-bold rounded-xl shadow-lg transition-all duration-300 transform bg-primary-variant text-white hover:scale-105 hover:shadow-2xl hover:-translate-y-1 active:scale-95">
                                    <i class="mr-2 text-lg ri-add-circle-line"></i> Claim Top Up
                                  </a>
                                </div>
                              </div>
                            </div>
                          </div>
                          <!-- Statistics Cards -->
                          <div wire:snapshot="{&quot;data&quot;:{&quot;todaysData&quot;:0,&quot;totalPaidToday&quot;:0,&quot;todaysOrders&quot;:0,&quot;balances&quot;:&quot;50889.530000001&quot;,&quot;wallet_balance&quot;:0,&quot;orderStats&quot;:[{&quot;total_orders&quot;:0,&quot;pending_count&quot;:0,&quot;pending_amount&quot;:0,&quot;pending_capacity&quot;:0,&quot;processing_count&quot;:0,&quot;processing_amount&quot;:0,&quot;processing_capacity&quot;:0,&quot;completed_count&quot;:0,&quot;completed_amount&quot;:0,&quot;completed_capacity&quot;:0,&quot;canceled_count&quot;:0,&quot;canceled_amount&quot;:0,&quot;canceled_capacity&quot;:0,&quot;total_paid&quot;:0,&quot;total_capacity&quot;:0},{&quot;s&quot;:&quot;std&quot;}]},&quot;memo&quot;:{&quot;id&quot;:&quot;X28iJEFlnwIZ82RTG4tX&quot;,&quot;name&quot;:&quot;dashboard.include.order-statistics&quot;,&quot;path&quot;:&quot;dashboard&quot;,&quot;method&quot;:&quot;GET&quot;,&quot;children&quot;:[],&quot;scripts&quot;:[],&quot;assets&quot;:[],&quot;errors&quot;:[],&quot;locale&quot;:&quot;en&quot;},&quot;checksum&quot;:&quot;349d6074f6a231ba875405e367e4ba8c2e7ae257e693dc6d277c2e9861f748d0&quot;}" wire:effects="[]" wire:id="X28iJEFlnwIZ82RTG4tX">
                            <!-- Stats Overview Cards -->
                            <div class="grid grid-cols-2 gap-3 mb-6 md:grid-cols-2 lg:grid-cols-4">
                              <div class="p-6 rounded-xl bg-primary-variant">
                                <div class="flex justify-between items-center">
                                  <div>
                                    <p class="text-xs font-semibold text-white md:text-sm">Wallet Balance</p>
                                    <h3 class="mt-1 text-lg font-bold text-white md:text-2xl">GH₵ 0.00 </h3>
                                  </div>
                                  <div class="hidden p-3 rounded-lg bg-primary md:block">
                                    <i class="text-2xl text-primary-variant ri-wallet-fill"></i>
                                  </div>
                                </div>
                              </div>
                              <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]-->
                              <div class="p-6 rounded-xl bg-primary-variant">
                                <div class="flex justify-between items-center">
                                  <div>
                                    <p class="text-xs font-semibold text-white md:text-sm">Orders Today</p>
                                    <h3 class="mt-1 text-lg font-bold text-white md:text-2xl"> 0</h3>
                                  </div>
                                  <div class="hidden p-3 rounded-lg bg-primary md:block">
                                    <i class="text-2xl text-primary-variant ri-shopping-cart-fill"></i>
                                  </div>
                                </div>
                              </div>
                              <div class="p-6 rounded-xl bg-primary-variant">
                                <div class="flex justify-between items-center">
                                  <div>
                                    <p class="text-xs font-semibold text-white md:text-sm">Amount Today</p>
                                    <h3 class="mt-1 text-lg font-bold text-white md:text-2xl">GH₵ 0.00</h3>
                                  </div>
                                  <div class="hidden p-3 rounded-lg bg-primary md:block">
                                    <i class="text-2xl text-primary-variant ri-money-dollar-circle-fill"></i>
                                  </div>
                                </div>
                              </div>
                              <div class="p-6 rounded-xl bg-primary-variant">
                                <div class="flex justify-between items-center">
                                  <div>
                                    <p class="text-xs font-semibold text-white md:text-sm">Bundle Today</p>
                                    <h3 class="mt-1 text-lg font-bold text-white md:text-2xl">0 GB</h3>
                                  </div>
                                  <div class="hidden p-3 rounded-lg bg-primary md:block">
                                    <i class="text-2xl text-primary-variant ri-database-2-fill"></i>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <!-- Order Status Cards -->
                            <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]-->
                          </div>
                          <!-- Data Packages Section -->
                          <div class="mb-6">
                            <div class="p-6 rounded-2xl bg-white shadow-lg border border-gray-200">
                              <h2 class="text-xl font-bold text-gray-800 mb-2">Data Packages</h2>
                              <p class="text-gray-600 mb-6">Select a network and choose your preferred data bundle.</p>
                              
                              <div>
                                <!-- Network Selection Buttons - 4 buttons now -->
                                <div class="grid grid-cols-2 gap-4 mb-8 md:grid-cols-4">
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
                                  
                                  <!-- Airtel BigTime Button -->
                                  <button 
                                    @click="selectedNetwork = 'airtel-bigtime'"
                                    :class="selectedNetwork === 'airtel-bigtime' ? 'border-blue-500 bg-blue-50 shadow-lg' : 'border-gray-300 hover:border-blue-500'"
                                    class="flex flex-col items-center p-4 rounded-xl border transition-all duration-200"
                                  >
                                    <i class="ri-signal-tower-line text-4xl text-blue-600 mb-2"></i>
                                    <span class="font-semibold text-gray-800">Airtel BigTime</span>
                                  </button>
                                  
                                  <!-- Airtel iShare Button -->
                                  <button 
                                    @click="selectedNetwork = 'airtel-ishare'"
                                    :class="selectedNetwork === 'airtel-ishare' ? 'border-purple-500 bg-purple-50 shadow-lg' : 'border-gray-300 hover:border-purple-500'"
                                    class="flex flex-col items-center p-4 rounded-xl border transition-all duration-200"
                                  >
                                    <i class="ri-share-line text-4xl text-purple-600 mb-2"></i>
                                    <span class="font-semibold text-gray-800">Airtel iShare</span>
                                  </button>
                                </div>
                                
                                <!-- Network Indicator -->
                                <div 
                                  class="mb-6 p-4 rounded-lg text-center font-bold text-lg uppercase"
                                  :class="{
                                    'bg-yellow-100 text-yellow-800': selectedNetwork === 'mtn',
                                    'bg-red-100 text-red-800': selectedNetwork === 'telecel',
                                    'bg-blue-100 text-blue-800': selectedNetwork === 'airtel-bigtime',
                                    'bg-purple-100 text-purple-800': selectedNetwork === 'airtel-ishare'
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
                                      
                                      <!-- Delivery Time -->
                                      <div class="mb-6">
                                        <p class="text-sm text-gray-600 flex items-center">
                                          <i class="ri-time-line mr-2"></i>
                                          <span x-text="'Delivered in ' + bundle.delivery"></span>
                                        </p>
                                      </div>
                                      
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
                                  <p class="text-lg">No bundles available for this network</p>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </main>
                    
                    <!-- Add cart initialization script -->
                    <script>
                    // Load cart count when page loads
                    document.addEventListener('DOMContentLoaded', function() {
                        fetch('/cart/count', {
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.count > 0) {
                                const cartBadge = document.querySelector('.cart-badge');
                                if (cartBadge) {
                                    cartBadge.textContent = data.count;
                                    cartBadge.classList.remove('hidden');
                                }
                            }
                        })
                        .catch(error => console.error('Error loading cart count:', error));
                    });
                    </script>
                    
                    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
                    <script>
                      window.app
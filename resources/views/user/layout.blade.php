<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="theme-color" content="#002c5f" />
  <link rel="apple-touch-icon" href="https://godlydatagh.com/logo.png">
  <title>3DataGh.com | Packages</title>
  
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#002c5f',
            'primary-variant': '#1e3a8a',
          }
        }
      }
    }
  </script>
  
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  
  <style>
    [x-cloak] { display: none !important; }
    
    .scrollbar-thin::-webkit-scrollbar { width: 4px; }
    .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
    .scrollbar-thin::-webkit-scrollbar-thumb { background-color: rgba(255, 255, 255, 0.1); border-radius: 2px; }
  </style>
</head>

<body x-data="{ 
        openSidebar: window.innerWidth >= 1024,
        showBundleModal: false,
        selectedBundle: null,
        selectedNetworkName: '',
        recipientNumber: '',
        isLoading: false,
        mtnBundles: [],
        telecelBundles: [],
        airtelBigtimeBundles: [],
        airtelIshareBundles: [],
        selectedNetwork: 'mtn'
    }" 
    x-init="initPackages()" 
    class="bg-gray-50">
  
  <!-- Sidebar -->
  <aside 
    x-cloak
    class="fixed inset-y-0 left-0 z-50 w-72 bg-black transition-transform duration-300 lg:translate-x-0"
    :class="{ '-translate-x-full': !openSidebar }"
  >
    <!-- Sidebar Header -->
    <div class="flex items-center justify-between p-4 border-b border-white/20">
      <div class="flex flex-col items-center w-full space-y-4">
        <div class="text-center">
          <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-primary to-yellow-500">3dataGh.com</span>
        </div>
        
        <!-- User Profile -->
        <div class="w-full p-4 rounded-xl bg-white/5">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center">
              <span class="text-xl font-bold text-primary-variant">m</span>
            </div>
            <div>
              <p class="text-sm font-medium text-white">{{ auth()->user()?->name ?? 'User' }}</p>
              <!-- <span class="text-xs text-primary">GD-366056</span> -->
            </div>
          </div>
          
          <a href="/load-wallet" class="mt-4 flex items-center justify-center space-x-2 w-full px-4 py-2 text-sm font-medium text-white bg-primary rounded-xl hover:bg-primary/80 transition-all">
            <i class="ri-wallet-3-line"></i>
            <span>Load Wallet</span>
          </a>
          
          <div class="mt-2 text-center">
            <span class="text-xs text-white/60">Balance: <span class="font-bold text-white">₵ {{ number_format(auth()->user()->balance, 2) }}</span></span>
          </div>
        </div>
      </div>
      
      <!-- Close button (mobile) -->
      <button @click="openSidebar = false" class="lg:hidden p-2 rounded-lg hover:bg-white/10">
        <i class="ri-close-line text-white"></i>
      </button>
    </div>
    
    <!-- Menu -->
    <nav class="flex-1 p-3 overflow-y-auto scrollbar-thin">
      <ul class="space-y-1">
        <li>
          <a href="/dashboard" class="flex items-center px-3 py-3 text-sm font-medium text-white/80 rounded-lg hover:bg-white/10 hover:text-white transition-colors">
            <i class="ri-home-4-line text-lg"></i>
            <span class="ml-3">Home</span>
          </a>
        </li>
        <li>
          <a href="/orders" class="flex items-center px-3 py-3 text-sm font-medium text-white/80 rounded-lg hover:bg-white/10 hover:text-white transition-colors">
            <i class="ri-history-line text-lg"></i>
            <span class="ml-3">Orders</span>
          </a>
        </li>
        <!--<li>
          <a href="https://godlydatagh.com/complaints" class="flex items-center px-3 py-3 text-sm font-medium text-white/80 rounded-lg hover:bg-white/10 hover:text-white transition-colors">
            <i class="ri-file-text-fill text-lg"></i>
            <span class="ml-3">Complaints</span>
          </a>
        </li> -->
        <li>
          <a href="load-wallet" class="flex items-center px-3 py-3 text-sm font-medium text-white/80 rounded-lg hover:bg-white/10 hover:text-white transition-colors">
            <i class="ri-wallet-fill text-lg"></i>
            <span class="ml-3">Transactions</span>
          </a>
        </li>
      </ul>
    </nav>
    
    <!-- Logout -->
    <div class="p-4 border-t border-white/10">
    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit" class="flex items-center justify-center space-x-3 w-full px-4 py-3 text-sm font-medium text-white/80 rounded-lg hover:bg-white/10 transition-colors">
            <i class="ri-logout-box-line"></i>
            <span>Logout</span>
        </button>
    </form>
</div>
  </aside>
  
  <!-- Mobile Overlay -->
  <div 
    x-show="openSidebar" 
    @click="openSidebar = false"
    x-cloak
    class="fixed inset-0 z-40 bg-black/50 lg:hidden"
  ></div>
  
  <!-- Main Content Wrapper -->
  <div class="lg:ml-72">
    
    <!-- Header -->
    <header class="sticky top-0 z-30 bg-primary border-b-4 border-primary-variant">
      <div class="flex items-center justify-between px-4 py-4">
        
        <!-- Mobile Menu Toggle -->
        <button @click="openSidebar = !openSidebar" class="lg:hidden p-2 rounded-xl bg-white">
          <i class="ri-menu-line text-primary"></i>
        </button>
        
        <!-- Page Title -->
        <div class="hidden lg:flex items-center space-x-4">
          <div class="w-10 h-10 rounded-xl bg-primary-variant flex items-center justify-center">
            <i class="ri-red-packet-fill text-primary"></i>
          </div>
          <div>
            <h1 class="text-xl font-bold text-white">Packages</h1>
            <p class="text-xs text-white/80">Dashboard</p>
          </div>
        </div>
        
        <!-- Mobile Title -->
        <span class="lg:hidden text-lg font-bold text-white">3dataGh.com</span>
        
        <!-- Right Section -->
        <div class="flex items-center space-x-3">
          <!-- Cart with Badge -->
          <a href="/orders" class="relative p-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-white">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
            </svg>
            <!-- Cart Badge -->
            <span class="cart-badge absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
          </a>
          
          <!-- Balance -->
          <span class="text-sm lg:text-xl font-bold text-white">₵ {{ number_format(auth()->user()->balance, 2) }}</span>
          
          <!-- User Menu -->
          <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center space-x-2 p-2 rounded-xl bg-primary-variant hover:bg-primary-variant/90 transition-colors">
              <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center">
                <span class="text-sm font-semibold text-white">m</span>
              </div>
              <div class="hidden lg:block text-left">
                <p class="text-sm font-medium text-primary">{{ auth()->user()?->name ?? 'User' }}</p>
                <p class="text-xs text-gray-400">Customer</p>
              </div>
              <i class="ri-arrow-down-s-line text-gray-400"></i>
            </button>
            
            <!-- Dropdown -->
            <div 
              x-show="open" 
              @click.away="open = false"
              x-cloak
              class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-2xl overflow-hidden"
            >
              <div class="p-4 bg-primary-variant">
                <div class="flex items-center space-x-3">
                  <div class="w-12 h-12 rounded-xl bg-primary flex items-center justify-center">
                    <span class="font-bold text-primary-variant">m</span>
                  </div>
                  <div>
                    <h4 class="font-semibold text-primary">{{ auth()->user()?->name ?? 'user' }}</h4>
                    <p class="text-sm text-gray-400">{{ auth()->user()?->email ?? '??' }}</p>
                  </div>
                </div>
              </div>
              
              <div class="p-2">
                <!-- <a href="#" class="flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-xl hover:bg-primary/10 transition-colors">
                  <i class="ri-user-line"></i>
                  <span>My Profile</span>
                </a> -->
                
                <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit" class="flex items-center justify-center space-x-3 w-full px-4 py-3 text-sm font-medium text-black rounded-lg hover:bg-white/10 transition-colors">
            <i class="ri-logout-box-line"></i>
            <span>Logout</span>
        </button>
    </form>
</div>
            </div>
          </div>
        </div>
      </div>
    </header>
    
    <!-- Main Content Area -->
    <main class="p-4 lg:p-6 min-h-screen pb-24 lg:pb-6">
      @yield('content')
    </main>
    
    <!-- Mobile Footer -->
    <div class="fixed bottom-0 left-0 right-0 z-50 lg:hidden bg-primary/95 border-t border-primary-variant shadow-lg">
      <div class="flex items-center justify-between px-2 py-2">
        <a href="/" class="flex flex-col items-center flex-1 p-2 rounded-lg hover:bg-primary-variant/30 transition-colors">
          <i class="ri-home-4-line text-lg text-white"></i>
          <span class="text-xs text-white mt-1">Home</span>
        </a>
        
        <!-- <a href="/orders" class="flex flex-col items-center flex-1 p-2 rounded-lg hover:bg-primary-variant/30 transition-colors">
          <i class="ri-history-line text-lg text-white"></i>
          <span class="text-xs text-white mt-1">Orders</span> 
        </a> -->
        
        <a href="/load-wallet" class="flex flex-col items-center flex-1 p-2 rounded-lg hover:bg-primary-variant/30 transition-colors">
          <i class="ri-wallet-3-line text-lg text-white"></i>
          <span class="text-xs text-white mt-1">Topup</span>
        </a>
        
        <a href="/orders" class="flex flex-col items-center flex-1 p-2 rounded-lg hover:bg-primary-variant/30 transition-colors relative">
          <i class="ri-shopping-cart-2-line text-lg text-white"></i>
          <span class="text-xs text-white mt-1">Cart</span>
          <!-- Mobile Cart Badge -->
          <span class="cart-badge-mobile absolute top-0 right-1/4 bg-red-600 text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center hidden">0</span>
        </a>
        
        <form action="/logout" method="post" class="flex-1">
          <input type="hidden" name="_token" value="FJXvV3mAPluhZmyADjpEo2Q5KuO2apOEsku2jSXw">
          <button type="submit" class="flex flex-col items-center w-full p-2 rounded-lg hover:bg-primary-variant/30 transition-colors">
            <i class="ri-logout-box-r-line text-lg text-white"></i>
            <span class="text-xs text-white mt-1">Logout</span>
          </button>
        </form>
      </div>
    </div>
    
  </div>

  <script>
// Auto-hide flash messages
setTimeout(() => {
    document.querySelectorAll('.flash-message').forEach(el => el.style.display = 'none');
}, 5000);

// Initialize sidebar state
window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024) {
        // Keep sidebar open on desktop
        const appElement = document.querySelector('[x-data]');
        if (appElement && appElement.__x) {
            appElement.__x.$data.openSidebar = true;
        }
    }
});

// Cart functionality
document.addEventListener('DOMContentLoaded', function() {
    loadCartCount();
    
    // Listen for cart updates from other components
    window.addEventListener('cartUpdated', function() {
        loadCartCount();
    });
});

// Function to load cart count
function loadCartCount() {
    fetch('/cart/count', {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Cart count response:', data);
        if (data.success !== false) {
            const count = data.count || data.cart_count || 0;
            updateCartCount(count);
        }
    })
    .catch(error => {
        console.error('Error loading cart count:', error);
        // Set count to 0 on error
        updateCartCount(0);
    });
}

// Update cart count globally
function updateCartCount(count) {
    console.log('Updating cart count to:', count);
    
    // Update desktop cart badge
    const cartBadge = document.querySelector('.cart-badge');
    if (cartBadge) {
        cartBadge.textContent = count;
        if (count > 0) {
            cartBadge.classList.remove('hidden');
        } else {
            cartBadge.classList.add('hidden');
        }
    }
    
    // Update mobile cart badge
    const mobileCartBadge = document.querySelector('.cart-badge-mobile');
    if (mobileCartBadge) {
        mobileCartBadge.textContent = count;
        if (count > 0) {
            mobileCartBadge.classList.remove('hidden');
        } else {
            mobileCartBadge.classList.add('hidden');
        }
    }
    
    // Also update any other cart badges
    document.querySelectorAll('.cart-badge:not(.cart-badge-mobile)').forEach(badge => {
        badge.textContent = count;
        if (count > 0) {
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    });
}

// Make functions available globally
window.updateCartCount = updateCartCount;
window.loadCartCount = loadCartCount;

// Dispatch cart update event (can be called from anywhere)
window.dispatchCartUpdate = function() {
    window.dispatchEvent(new CustomEvent('cartUpdated'));
    loadCartCount();
};

// Initialize packages (for dashboard blade)
function initPackages() {
    // This function will be called by your dashboard blade
    // The actual initialization logic is in the dashboard blade
    console.log('Layout initPackages called');
}
</script>

</body>
</html>
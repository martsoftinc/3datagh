<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="Diakonet Solutions" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <!-- PWA -->
    <meta name="theme-color" content="#002c5f" />
    <link rel="apple-touch-icon" href="https://3datagh.com/logo.png">
    <title>3datagh | Login</title>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#002c5f',
                        'primary-variant': '#004080',
                        'secondary-dark': '#001a3a',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 8s ease-in-out infinite 2s',
                        'float-slow': 'float 10s ease-in-out infinite',
                        'bubble-rise-1': 'bubbleRise 8s linear infinite',
                        'bubble-rise-2': 'bubbleRise 10s linear infinite 1s',
                        'bubble-rise-3': 'bubbleRise 7s linear infinite 2s',
                        'bubble-rise-4': 'bubbleRise 9s linear infinite 3s',
                        'bubble-rise-5': 'bubbleRise 11s linear infinite 4s',
                        'bubble-float-1': 'bubbleFloat 12s ease-in-out infinite',
                        'bubble-float-2': 'bubbleFloat 15s ease-in-out infinite 1s',
                        'bubble-float-3': 'bubbleFloat 10s ease-in-out infinite 2s',
                        'bubble-float-4': 'bubbleFloat 13s ease-in-out infinite 3s',
                        'droplet-1': 'droplet 5s ease-in-out infinite',
                        'droplet-2': 'droplet 4s ease-in-out infinite 1s',
                        'droplet-3': 'droplet 6s ease-in-out infinite 2s',
                        'droplet-4': 'droplet 5s ease-in-out infinite 3s',
                        'droplet-5': 'droplet 4s ease-in-out infinite 4s',
                        'droplet-6': 'droplet 7s ease-in-out infinite 5s',
                        'bounce-slow': 'bounce 2s infinite',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'fade-in': 'fadeIn 0.8s ease-out forwards',
                        'fade-in-delayed': 'fadeIn 0.8s ease-out 0.2s forwards',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        bubbleRise: {
                            '0%': { transform: 'translateY(100vh) scale(0)', opacity: '0' },
                            '10%': { opacity: '1' },
                            '90%': { opacity: '1' },
                            '100%': { transform: 'translateY(-100px) scale(1)', opacity: '0' },
                        },
                        bubbleFloat: {
                            '0%, 100%': { transform: 'translateX(0px) translateY(0px)' },
                            '25%': { transform: 'translateX(-10px) translateY(-5px)' },
                            '50%': { transform: 'translateX(10px) translateY(-15px)' },
                            '75%': { transform: 'translateX(-5px) translateY(-10px)' },
                        },
                        droplet: {
                            '0%, 100%': { transform: 'translateY(0px) scale(1)', opacity: '1' },
                            '50%': { transform: 'translateY(-5px) scale(1.1)', opacity: '0.8' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                    },
                },
            },
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="flex flex-col h-screen bg-gradient-to-bl from-primary to-secondary-dark">
    <main class="flex flex-col flex-grow justify-center items-center">
        <div class="w-full">
            <div class="flex overflow-hidden relative min-h-screen bg-primary">
                <!-- Animated Background Elements (Unchanged) -->
                <div class="overflow-hidden absolute inset-0 pointer-events-none">
                    <div class="absolute left-10 top-20 w-64 h-64 rounded-full blur-3xl bg-primary-variant/10 animate-float"></div>
                    <div class="absolute right-10 bottom-20 w-80 h-80 rounded-full blur-3xl bg-primary-variant/10 animate-float-delayed"></div>
                    <div class="absolute top-1/2 left-1/3 w-48 h-48 rounded-full blur-2xl bg-primary-variant/5 animate-float-slow"></div>
                    <!-- Bubbles and Droplets... -->
                    <div class="absolute left-[10%] bottom-0 w-20 h-20 rounded-full backdrop-blur-md bg-gradient-to-br from-white/40 via-white/20 to-transparent border border-white/40 shadow-lg animate-bubble-rise-1"></div>
                    <div class="absolute left-[45%] bottom-0 w-28 h-28 rounded-full backdrop-blur-md bg-gradient-to-br from-white/45 via-white/25 to-transparent border border-white/50 shadow-xl animate-bubble-rise-3"></div>
                    <div class="absolute right-[15%] top-[20%] w-32 h-32 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/30 via-primary-variant/10 to-transparent border border-white/40 shadow-xl animate-bubble-float-1"></div>
                </div>

                <!-- Login Form - Centered -->
                <div class="flex relative z-10 flex-1 justify-center items-center px-3 py-6 sm:px-6 sm:py-12">
                    <!-- ADDED 'loading: false' to x-data -->
                    <div class="w-full max-w-md" x-data="{ show: false, loading: false }" x-init="setTimeout(() => show = true, 100)">
                        
                        <!-- Logo/Brand -->
                        <div class="mb-4 text-center sm:mb-8" x-show="show" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                            <div class="inline-flex justify-center items-center mb-3 w-16 h-16 rounded-xl shadow-xl transition-transform duration-300 bg-white animate-bounce-slow hover:scale-110 sm:mb-6 sm:w-20 sm:h-20 sm:rounded-2xl sm:shadow-2xl">
                                <p class="text-2xl text-primary animate-pulse-slow sm:text-3xl">3data</p>
                            </div>
                            <h1 class="mb-1 text-xl font-bold text-white animate-fade-in sm:mb-2 sm:text-3xl">3dataGh.com</h1>
                            <p class="text-sm text-white animate-fade-in-delayed sm:text-lg">Sign in to continue</p>
                        </div>

                        <!-- Login Card -->
                        <div class="p-4 bg-white rounded-xl shadow-xl transition-shadow duration-500 sm:p-6 sm:rounded-2xl sm:shadow-2xl md:p-10 hover:shadow-3xl" x-show="show" x-transition:enter="transition ease-out duration-700 delay-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                            
                            <!-- ATTACHED @submit handler to set loading state -->
                            <form class="space-y-4 sm:space-y-6" action="{{ route('user.login') }}" method="POST" @submit="loading = true">
                                @csrf

                                @if ($errors->has('loginError'))
                                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
                                        <p class="text-sm text-red-600 font-medium">{{ $errors->first('loginError') }}</p>
                                    </div>
                                @endif

                                @if (session('status'))
                                    <div class="flex items-center p-4 mb-6 text-green-700 bg-green-50 border border-green-400 rounded-lg">
                                        <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                        <span>{{ session('status') }}</span>
                                    </div>
                                @endif

                                <!-- Email Field -->
                                <div class="space-y-1 sm:space-y-2" x-show="show" x-transition:enter="transition ease-out duration-500 delay-300">
                                    <label class="block text-sm font-semibold text-gray-800 sm:text-base">Email Address</label>
                                    <div class="relative group">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 transition-transform duration-300 pointer-events-none sm:pl-4">
                                            <i class="text-lg text-gray-400 ri-mail-line group-focus-within:text-primary-variant sm:text-xl"></i>
                                        </div>
                                        <input type="email" name="email" placeholder="your@email.com" class="py-3 pr-3 pl-10 w-full text-sm bg-gray-50 rounded-lg border-2 border-gray-200 transition-all duration-300 focus:bg-white focus:ring-2 focus:ring-black focus:border-black focus:scale-[1.02] sm:py-4 sm:pl-12 sm:text-base sm:rounded-xl" required>
                                    </div>
                                </div>

                                <!-- Password Field -->
                                <div class="space-y-1 sm:space-y-2" x-data="{ showPassword: false }" x-show="show" x-transition:enter="transition ease-out duration-500 delay-400">
                                    <div class="flex justify-between items-baseline">
                                        <label class="block text-sm font-semibold text-gray-800 sm:text-base">Password</label>
                                        <a href="/forgot-password" class="text-xs font-medium transition-all duration-200 text-primary-variant hover:text-primary hover:underline sm:text-sm">Forgot Password?</a>
                                    </div>
                                    <div class="relative group">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none sm:pl-4">
                                            <i class="text-lg text-gray-400 ri-lock-line group-focus-within:text-primary-variant sm:text-xl"></i>
                                        </div>
                                        <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Enter your password" class="py-3 pr-10 pl-10 w-full text-sm bg-gray-50 rounded-lg border-2 border-gray-200 transition-all duration-300 focus:bg-white focus:ring-2 focus:ring-black focus:border-black focus:scale-[1.02] sm:py-4 sm:pr-12 sm:pl-12 sm:text-base sm:rounded-xl" required>
                                        <div class="flex absolute inset-y-0 right-0 items-center pr-3 sm:pr-4">
                                            <i @click="showPassword = !showPassword" :class="showPassword ? 'ri-eye-off-line' : 'ri-eye-line'" class="text-lg text-gray-400 transition-all duration-200 cursor-pointer hover:text-primary-variant sm:text-xl"></i>
                                        </div>
                                    </div>
                                </div>

                                <!-- Login Button with Disable Logic -->
                                <div x-show="show" x-transition:enter="transition ease-out duration-500 delay-600">
                                    <button 
                                        type="submit" 
                                        :disabled="loading"
                                        :class="loading ? 'opacity-70 cursor-not-allowed scale-100' : 'hover:scale-105 active:scale-95 hover:shadow-2xl hover:-translate-y-1'"
                                        class="flex justify-center items-center px-4 py-3 mt-3 w-full text-base font-bold rounded-lg shadow-lg transition-all duration-300 transform text-white bg-primary sm:px-6 sm:py-4 sm:mt-4 sm:text-lg sm:rounded-xl">
                                        
                                        <!-- Show spinner icon only when loading -->
                                        <i x-show="loading" class="mr-2 ri-loader-4-line animate-spin"></i>
                                        <!-- Show login icon only when not loading -->
                                        <i x-show="!loading" class="mr-1 ri-login-box-line sm:mr-2"></i>
                                        
                                        <span x-text="loading ? 'Signing In...' : 'Sign In'"></span>
                                    </button>
                                </div>
                            </form>

                            <!-- Divider -->
                            <div class="flex gap-2 items-center my-4 sm:gap-4 sm:my-6">
                                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-gray-300 to-gray-300"></div>
                                <span class="text-xs font-medium text-gray-500 sm:text-sm">OR</span>
                                <div class="flex-1 h-px bg-gradient-to-l from-transparent via-gray-300 to-gray-300"></div>
                            </div>

                            <!-- Register Link -->
                            <div class="text-center">
                                <p class="text-sm text-gray-700 sm:text-base"> Don't have an account? <a href="/register" class="inline-block font-bold transition-all duration-300 text-primary-variant hover:text-primary hover:underline hover:translate-x-1"> Create Account </a> </p>
                            </div>
                        </div>

                        <!-- WhatsApp Channel Section -->
                        <div class="p-3 mt-4 bg-white rounded-xl border-2 border-green-500 shadow-lg sm:p-4 sm:mt-6 sm:rounded-2xl md:p-5 hover:scale-[1.02] transition-all duration-300" x-show="show" x-transition:enter="transition ease-out duration-700 delay-900">
                            <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-4">
                                <div class="flex flex-1 gap-2 items-center sm:gap-3">
                                    <div class="flex flex-shrink-0 justify-center items-center w-10 h-10 bg-green-500 rounded-lg shadow-md animate-bounce-slow sm:w-12 sm:h-12 sm:rounded-xl">
                                        <i class="text-xl text-white ri-whatsapp-line sm:text-2xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-sm font-bold text-gray-900 sm:text-base">Get support</h3>
                                    </div>
                                </div>
                                <a href="https://api.whatsapp.com/send/?phone=233540210522&text=Hello+I+need+support" target="_blank" class="inline-flex justify-center items-center px-4 py-2 w-full text-xs font-bold text-white bg-green-500 rounded-lg shadow-md transition-all duration-300 sm:px-6 sm:py-3 hover:bg-green-600 md:w-auto">
                                    <i class="mr-1 ri-links-line sm:mr-2"></i>
                                    Contact Us
                                </a>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="mt-4 text-center sm:mt-6" x-show="show" x-transition:enter="transition ease-out duration-700 delay-1000">
                            <p class="text-xs text-white sm:text-sm"> By signing in, you agree to our <a href="#" class="font-semibold text-white hover:underline">Terms</a> and <a href="#" class="font-semibold text-white hover:underline">Privacy Policy</a> </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
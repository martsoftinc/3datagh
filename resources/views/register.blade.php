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
    <link rel="apple-touch-icon" href="https://godlydatagh.com/logo.png">
    <title>3datagh.com| Register</title>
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
        /* Additional custom styles if needed */
    </style>
</head>
<body class="flex flex-col h-screen bg-gradient-to-bl from-primary to-secondary-dark">
    <main class="flex flex-col flex-grow justify-center items-center">
        <div class="w-full">
            <div class="flex overflow-hidden relative min-h-screen bg-primary">
                <!-- Animated Background Elements -->
                <div class="overflow-hidden absolute inset-0 pointer-events-none">
                    <!-- Large Floating Glows -->
                    <div class="absolute left-10 top-20 w-64 h-64 rounded-full blur-3xl bg-primary-variant/10 animate-float"></div>
                    <div class="absolute right-10 bottom-20 w-80 h-80 rounded-full blur-3xl bg-primary-variant/10 animate-float-delayed"></div>
                    <div class="absolute top-1/2 left-1/3 w-48 h-48 rounded-full blur-2xl bg-primary-variant/5 animate-float-slow"></div>
                    <!-- Animated Bubbles Layer 1 - Rising Bubbles (Liquid Glass) -->
                    <div class="absolute left-[10%] bottom-0 w-20 h-20 rounded-full backdrop-blur-md bg-gradient-to-br from-white/40 via-white/20 to-transparent border border-white/40 shadow-lg shadow-primary-variant/20 animate-bubble-rise-1"></div>
                    <div class="absolute left-[25%] bottom-0 w-16 h-16 rounded-full backdrop-blur-md bg-gradient-to-br from-white/35 via-white/15 to-transparent border border-white/30 shadow-lg shadow-primary-variant/15 animate-bubble-rise-2"></div>
                    <div class="absolute left-[45%] bottom-0 w-28 h-28 rounded-full backdrop-blur-md bg-gradient-to-br from-white/45 via-white/25 to-transparent border border-white/50 shadow-xl shadow-primary-variant/25 animate-bubble-rise-3"></div>
                    <div class="absolute left-[60%] bottom-0 w-18 h-18 rounded-full backdrop-blur-md bg-gradient-to-br from-white/40 via-white/20 to-transparent border border-white/40 shadow-lg shadow-primary-variant/20 animate-bubble-rise-4"></div>
                    <div class="absolute left-[80%] bottom-0 w-24 h-24 rounded-full backdrop-blur-md bg-gradient-to-br from-white/38 via-white/18 to-transparent border border-white/35 shadow-lg shadow-primary-variant/18 animate-bubble-rise-5"></div>
                    <!-- Additional Rising Bubbles -->
                    <div class="absolute left-[5%] bottom-0 w-14 h-14 rounded-full backdrop-blur-md bg-gradient-to-br from-white/42 via-white/22 to-transparent border border-white/42 shadow-lg shadow-primary-variant/22 animate-bubble-rise-1" style="animation-delay: 7s;"></div>
                    <div class="absolute left-[35%] bottom-0 w-22 h-22 rounded-full backdrop-blur-md bg-gradient-to-br from-white/38 via-white/18 to-transparent border border-white/38 shadow-lg shadow-primary-variant/18 animate-bubble-rise-3" style="animation-delay: 4s;"></div>
                    <div class="absolute left-[70%] bottom-0 w-18 h-18 rounded-full backdrop-blur-md bg-gradient-to-br from-white/36 via-white/16 to-transparent border border-white/36 shadow-lg shadow-primary-variant/16 animate-bubble-rise-2" style="animation-delay: 8s;"></div>
                    <div class="absolute left-[90%] bottom-0 w-20 h-20 rounded-full backdrop-blur-md bg-gradient-to-br from-white/40 via-white/20 to-transparent border border-white/40 shadow-lg shadow-primary-variant/20 animate-bubble-rise-4" style="animation-delay: 5s;"></div>
                    <div class="absolute left-[15%] bottom-0 w-12 h-12 rounded-full backdrop-blur-md bg-gradient-to-br from-white/34 via-white/14 to-transparent border border-white/34 shadow-lg shadow-primary-variant/14 animate-bubble-rise-5" style="animation-delay: 10s;"></div>
                    <!-- Animated Bubbles Layer 2 - Floating Bubbles (Liquid Glass) -->
                    <div class="absolute right-[15%] top-[20%] w-32 h-32 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/30 via-primary-variant/10 to-transparent border border-white/40 shadow-xl shadow-primary-variant/30 animate-bubble-float-1">
                        <div class="absolute top-4 left-4 w-6 h-6 rounded-full blur-sm bg-white/60"></div>
                    </div>
                    <div class="absolute left-[20%] top-[40%] w-40 h-40 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/35 via-primary-variant/15 to-transparent border border-white/45 shadow-2xl shadow-primary-variant/35 animate-bubble-float-2">
                        <div class="absolute top-5 left-5 w-8 h-8 rounded-full blur-sm bg-white/60"></div>
                    </div>
                    <div class="absolute right-[30%] top-[60%] w-28 h-28 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/32 via-primary-variant/12 to-transparent border border-white/40 shadow-xl shadow-primary-variant/28 animate-bubble-float-3">
                        <div class="absolute top-3 left-3 w-5 h-5 rounded-full blur-sm bg-white/60"></div>
                    </div>
                    <div class="absolute left-[70%] top-[30%] w-32 h-32 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/28 via-primary-variant/8 to-transparent border border-white/35 shadow-xl shadow-primary-variant/25 animate-bubble-float-4">
                        <div class="absolute top-4 left-4 w-6 h-6 rounded-full blur-sm bg-white/60"></div>
                    </div>
                    <!-- Additional Floating Bubbles -->
                    <div class="absolute right-[5%] top-[50%] w-24 h-24 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/32 via-primary-variant/12 to-transparent border border-white/38 shadow-xl shadow-primary-variant/28 animate-bubble-float-1">
                        <div class="absolute top-3 left-3 w-5 h-5 rounded-full blur-sm bg-white/60"></div>
                    </div>
                    <div class="absolute left-[8%] top-[15%] w-28 h-28 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/30 via-primary-variant/10 to-transparent border border-white/36 shadow-xl shadow-primary-variant/26 animate-bubble-float-3">
                        <div class="absolute top-3 left-3 w-5 h-5 rounded-full blur-sm bg-white/60"></div>
                    </div>
                    <div class="absolute right-[45%] top-[35%] w-36 h-36 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/33 via-primary-variant/13 to-transparent border border-white/42 shadow-2xl shadow-primary-variant/32 animate-bubble-float-2">
                        <div class="absolute top-4 left-4 w-7 h-7 rounded-full blur-sm bg-white/60"></div>
                    </div>
                    <div class="absolute left-[85%] top-[65%] w-26 h-26 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/29 via-primary-variant/9 to-transparent border border-white/34 shadow-xl shadow-primary-variant/24 animate-bubble-float-4">
                        <div class="absolute top-3 left-3 w-5 h-5 rounded-full blur-sm bg-white/60"></div>
                    </div>
                    <div class="absolute left-[50%] top-[75%] w-30 h-30 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/31 via-primary-variant/11 to-transparent border border-white/37 shadow-xl shadow-primary-variant/27 animate-bubble-float-1">
                        <div class="absolute top-3 left-3 w-6 h-6 rounded-full blur-sm bg-white/60"></div>
                    </div>
                    <!-- Small Droplets (Liquid Glass) -->
                    <div class="absolute left-[15%] top-[15%] w-6 h-6 rounded-full backdrop-blur-sm bg-white/50 border border-white/60 shadow-md shadow-primary-variant/20 animate-droplet-1"></div>
                    <div class="absolute left-[35%] top-[25%] w-4 h-4 rounded-full backdrop-blur-sm bg-white/45 border border-white/55 shadow-md shadow-primary-variant/15 animate-droplet-2"></div>
                    <div class="absolute right-[25%] top-[45%] w-8 h-8 rounded-full backdrop-blur-sm bg-white/50 border border-white/60 shadow-md shadow-primary-variant/20 animate-droplet-3"></div>
                    <div class="absolute right-[40%] top-[70%] w-4 h-4 rounded-full backdrop-blur-sm bg-white/48 border border-white/58 shadow-md shadow-primary-variant/18 animate-droplet-4"></div>
                    <div class="absolute left-[55%] top-[55%] w-6 h-6 rounded-full backdrop-blur-sm bg-white/52 border border-white/62 shadow-md shadow-primary-variant/22 animate-droplet-5"></div>
                    <div class="absolute right-[60%] top-[35%] w-4 h-4 rounded-full backdrop-blur-sm bg-white/46 border border-white/56 shadow-md shadow-primary-variant/16 animate-droplet-6"></div>
                    <!-- Additional Droplets -->
                    <div class="absolute left-[42%] top-[10%] w-5 h-5 rounded-full backdrop-blur-sm bg-white/48 border border-white/58 shadow-md shadow-primary-variant/18 animate-droplet-1"></div>
                    <div class="absolute right-[18%] top-[65%] w-4 h-4 rounded-full backdrop-blur-sm bg-white/44 border border-white/54 shadow-md shadow-primary-variant/14 animate-droplet-3"></div>
                    <div class="absolute left-[78%] top-[22%] w-6 h-6 rounded-full backdrop-blur-sm bg-white/51 border border-white/61 shadow-md shadow-primary-variant/21 animate-droplet-5"></div>
                    <div class="absolute right-[8%] top-[38%] w-5 h-5 rounded-full backdrop-blur-sm bg-white/47 border border-white/57 shadow-md shadow-primary-variant/17 animate-droplet-2"></div>
                    <div class="absolute left-[28%] top-[68%] w-4 h-4 rounded-full backdrop-blur-sm bg-white/49 border border-white/59 shadow-md shadow-primary-variant/19 animate-droplet-4"></div>
                    <div class="absolute right-[52%] top-[12%] w-5 h-5 rounded-full backdrop-blur-sm bg-white/50 border border-white/60 shadow-md shadow-primary-variant/20 animate-droplet-6"></div>
                    <div class="absolute left-[65%] top-[48%] w-4 h-4 rounded-full backdrop-blur-sm bg-white/45 border border-white/55 shadow-md shadow-primary-variant/15 animate-droplet-1"></div>
                    <div class="absolute right-[72%] top-[58%] w-6 h-6 rounded-full backdrop-blur-sm bg-white/52 border border-white/62 shadow-md shadow-primary-variant/22 animate-droplet-3"></div>
                </div>
                <!-- Registration Form - Centered -->
                <div class="flex relative z-10 flex-1 justify-center items-center px-3 py-6 sm:px-6 sm:py-12">
                    <div class="w-full max-w-md" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
                        <!-- Logo/Brand -->
                        <div class="mb-4 text-center sm:mb-8" x-show="show" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                            <div class="inline-flex justify-center items-center mb-3 w-16 h-16 rounded-xl shadow-xl transition-transform duration-300 bg-white animate-bounce-slow hover:scale-110 sm:mb-6 sm:w-20 sm:h-20 sm:rounded-2xl sm:shadow-2xl">
                                <p class="text-2xl text-primary animate-pulse-slow sm:text-3xl">3data</p>
                            </div>
                            <h1 class="mb-1 text-xl font-bold text-white animate-fade-in sm:mb-2 sm:text-3xl">3datagh.com</h1>
                            <p class="text-sm text-white animate-fade-in-delayed sm:text-lg">Create your account</p>
                        </div>
                        <!-- Registration Card -->
                        <div class="p-4 bg-white rounded-xl shadow-xl transition-shadow duration-500 sm:p-6 sm:rounded-2xl sm:shadow-2xl md:p-10 hover:shadow-3xl" x-show="show" x-transition:enter="transition ease-out duration-700 delay-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                            <form class="space-y-4 sm:space-y-6" action="{{ route('register') }}" method="POST">
                                @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li><p class="text-red-600">{{ $error }}</p></li>
            @endforeach
        </ul>
    </div>
@endif
                                @csrf
                                <!-- Full Name Field -->
                                <div class="space-y-1 sm:space-y-2" x-show="show" x-transition:enter="transition ease-out duration-500 delay-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                                    <label class="block text-sm font-semibold text-gray-800 sm:text-base">Full Name</label>
                                    <div class="relative group">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 transition-transform duration-300 pointer-events-none group-focus-within:scale-110 sm:pl-4">
                                            <i class="text-lg text-gray-400 ri-user-line group-focus-within:text-primary-variant sm:text-xl"></i>
                                        </div>
                                        <input type="text" name="name" placeholder="Enter your full name" class="py-3 pr-3 pl-10 w-full text-sm bg-gray-50 rounded-lg border-2 border-gray-200 transition-all duration-300 focus:bg-white focus:ring-2 focus:ring-black focus:border-black focus:scale-[1.02] hover:border-gray-300 sm:py-4 sm:pr-4 sm:pl-12 sm:text-base sm:rounded-xl" required>
                                    </div>
                                </div>
                                <!-- Email Field -->
                                <div class="space-y-1 sm:space-y-2" x-show="show" x-transition:enter="transition ease-out duration-500 delay-400" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                                    <label class="block text-sm font-semibold text-gray-800 sm:text-base">Email Address</label>
                                    <div class="relative group">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 transition-transform duration-300 pointer-events-none group-focus-within:scale-110 sm:pl-4">
                                            <i class="text-lg text-gray-400 ri-mail-line group-focus-within:text-primary-variant sm:text-xl"></i>
                                        </div>
                                        <input type="email" name="email" placeholder="your@email.com" class="py-3 pr-3 pl-10 w-full text-sm bg-gray-50 rounded-lg border-2 border-gray-200 transition-all duration-300 focus:bg-white focus:ring-2 focus:ring-black focus:border-black focus:scale-[1.02] hover:border-gray-300 sm:py-4 sm:pr-4 sm:pl-12 sm:text-base sm:rounded-xl" required>
                                    </div>
                                </div>
                                <!-- Mobile Number Field -->
                                <div class="space-y-1 sm:space-y-2" x-show="show" x-transition:enter="transition ease-out duration-500 delay-500" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                                    <label class="block text-sm font-semibold text-gray-800 sm:text-base">Mobile Number</label>
                                    <div class="relative group">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 transition-transform duration-300 pointer-events-none group-focus-within:scale-110 sm:pl-4">
                                            <i class="text-lg text-gray-400 ri-phone-line group-focus-within:text-primary-variant sm:text-xl"></i>
                                        </div>
                                        <input type="tel" name="phone" placeholder="Enter your mobile number" class="py-3 pr-3 pl-10 w-full text-sm bg-gray-50 rounded-lg border-2 border-gray-200 transition-all duration-300 focus:bg-white focus:ring-2 focus:ring-black focus:border-black focus:scale-[1.02] hover:border-gray-300 sm:py-4 sm:pr-4 sm:pl-12 sm:text-base sm:rounded-xl" required>
                                    </div>
                                </div>
                                <!-- Password Field -->
                                <div class="space-y-1 sm:space-y-2" x-data="{ showPassword: false }" x-show="show" x-transition:enter="transition ease-out duration-500 delay-600" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                                    <label class="block text-sm font-semibold text-gray-800 sm:text-base">Password</label>
                                    <div class="relative group">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 transition-transform duration-300 pointer-events-none group-focus-within:scale-110 sm:pl-4">
                                            <i class="text-lg text-gray-400 ri-lock-line group-focus-within:text-primary-variant sm:text-xl"></i>
                                        </div>
                                        <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Enter your password" class="py-3 pr-10 pl-10 w-full text-sm bg-gray-50 rounded-lg border-2 border-gray-200 transition-all duration-300 focus:bg-white focus:ring-2 focus:ring-black focus:border-black focus:scale-[1.02] hover:border-gray-300 sm:py-4 sm:pr-12 sm:pl-12 sm:text-base sm:rounded-xl" required>
                                        <div class="flex absolute inset-y-0 right-0 items-center pr-3 sm:pr-4">
                                            <i @click="showPassword = !showPassword" :class="showPassword ? 'ri-eye-off-line' : 'ri-eye-line'" class="text-lg text-gray-400 transition-all duration-200 cursor-pointer hover:text-primary-variant hover:scale-110 sm:text-xl"></i>
                                        </div>
                                    </div>
                                </div>
                                <!-- Register Button -->
                                <div x-show="show" x-transition:enter="transition ease-out duration-500 delay-700" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                                    <button type="submit" class="px-4 py-3 mt-3 w-full text-base font-bold rounded-lg shadow-lg transition-all duration-300 transform text-white bg-primary hover:scale-105 hover:shadow-2xl hover:-translate-y-1 active:scale-95 sm:px-6 sm:py-4 sm:mt-4 sm:text-lg sm:rounded-xl">
                                        <i class="mr-1 ri-user-add-line sm:mr-2"></i>
                                        Create Account
                                    </button>
                                </div>
                            </form>
                            <!-- Divider -->
                            <div class="flex gap-2 items-center my-4 sm:gap-4 sm:my-6" x-show="show" x-transition:enter="transition ease-out duration-500 delay-800" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-gray-300 to-gray-300"></div>
                                <span class="text-xs font-medium text-gray-500 sm:text-sm">OR</span>
                                <div class="flex-1 h-px bg-gradient-to-l from-transparent via-gray-300 to-gray-300"></div>
                            </div>
                            <!-- Login Link -->
                            <div class="text-center" x-show="show" x-transition:enter="transition ease-out duration-500 delay-900" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                                <p class="text-sm text-gray-700 sm:text-base"> Already have an account? <a href="/" class="inline-block font-bold transition-all duration-300 text-primary-variant hover:text-primary hover:underline hover:translate-x-1"> Sign In </a> </p>
                            </div>
                        </div>
                        <!-- WhatsApp Channel Section -->
                        <div class="p-3 mt-4 bg-white rounded-xl border-2 border-green-500 shadow-lg sm:p-4 sm:mt-6 sm:rounded-2xl md:p-5 hover:shadow-xl hover:border-green-600 hover:scale-[1.02] transition-all duration-300" x-show="show" x-transition:enter="transition ease-out duration-700 delay-1000" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                            <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-4">
                                <div class="flex flex-1 gap-2 items-center sm:gap-3">
                                    <div class="flex flex-shrink-0 justify-center items-center w-10 h-10 bg-green-500 rounded-lg shadow-md animate-bounce-slow sm:w-12 sm:h-12 sm:rounded-xl">
                                        <i class="text-xl text-white ri-whatsapp-line sm:text-2xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-sm font-bold text-gray-900 sm:text-base">Connect with us on whatsapp</h3>
                                        <p class="text-xs text-gray-600 sm:text-sm">Get instant updates & support</p>
                                    </div>
                                </div>
                                <a href="https://api.whatsapp.com/send/?phone=233540210522" target="_blank" class="inline-flex justify-center items-center px-4 py-2 w-full text-xs font-bold text-white bg-green-500 rounded-lg shadow-md transition-all duration-300 sm:px-6 sm:py-3 sm:text-sm sm:rounded-xl md:w-auto hover:bg-green-600 hover:shadow-lg hover:scale-105 hover:-translate-y-1 active:scale-95">
                                    <i class="mr-1 ri-links-line sm:mr-2"></i>
                                    Join Now
                                </a>
                            </div>
                        </div>
                        <!-- Footer -->
                        <div class="mt-4 text-center sm:mt-6" x-show="show" x-transition:enter="transition ease-out duration-700 delay-1100" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                            <p class="text-xs text-white sm:text-sm"> By creating an account, you agree to our <a href="#" class="font-semibold transition-all text-white hover:text-gray-200 hover:underline">Terms</a> and <a href="#" class="font-semibold transition-all text-white hover:text-gray-200 hover:underline">Privacy Policy</a> </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
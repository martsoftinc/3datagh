<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keywords" content="" />
    <meta name="description" content="Reset your password for 3dataGh.com" />
    <meta name="author" content="Diakonet Solutions" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <meta name="theme-color" content="#002c5f" />
    <link rel="apple-touch-icon" href="https://3datagh.com/logo.png">
    <title>3datagh | Forgot Password</title>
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
                        'shake': 'shake 0.5s cubic-bezier(0.36, 0.07, 0.19, 0.97) both',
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
                        shake: {
                            '10%, 90%': { transform: 'translateX(-1px)' },
                            '20%, 80%': { transform: 'translateX(2px)' },
                            '30%, 50%, 70%': { transform: 'translateX(-3px)' },
                            '40%, 60%': { transform: 'translateX(3px)' },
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
                <!-- Animated Background Elements -->
                <div class="overflow-hidden absolute inset-0 pointer-events-none">
                    <div class="absolute left-10 top-20 w-64 h-64 rounded-full blur-3xl bg-primary-variant/10 animate-float"></div>
                    <div class="absolute right-10 bottom-20 w-80 h-80 rounded-full blur-3xl bg-primary-variant/10 animate-float-delayed"></div>
                    <div class="absolute top-1/2 left-1/3 w-48 h-48 rounded-full blur-2xl bg-primary-variant/5 animate-float-slow"></div>
                    <div class="absolute left-[10%] bottom-0 w-20 h-20 rounded-full backdrop-blur-md bg-gradient-to-br from-white/40 via-white/20 to-transparent border border-white/40 animate-bubble-rise-1"></div>
                    <div class="absolute left-[25%] bottom-0 w-16 h-16 rounded-full backdrop-blur-md bg-gradient-to-br from-white/35 via-white/15 to-transparent border border-white/30 animate-bubble-rise-2"></div>
                    <div class="absolute left-[45%] bottom-0 w-28 h-28 rounded-full backdrop-blur-md bg-gradient-to-br from-white/45 via-white/25 to-transparent border border-white/50 animate-bubble-rise-3"></div>
                    <div class="absolute left-[60%] bottom-0 w-18 h-18 rounded-full backdrop-blur-md bg-gradient-to-br from-white/40 via-white/20 to-transparent border border-white/40 animate-bubble-rise-4"></div>
                    <div class="absolute left-[80%] bottom-0 w-24 h-24 rounded-full backdrop-blur-md bg-gradient-to-br from-white/38 via-white/18 to-transparent border border-white/35 animate-bubble-rise-5"></div>
                    <div class="absolute right-[15%] top-[20%] w-32 h-32 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/30 via-primary-variant/10 to-transparent border border-white/40 animate-bubble-float-1"></div>
                    <div class="absolute left-[20%] top-[40%] w-40 h-40 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/35 via-primary-variant/15 to-transparent border border-white/45 animate-bubble-float-2"></div>
                    <div class="absolute right-[30%] top-[60%] w-28 h-28 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/32 via-primary-variant/12 to-transparent border border-white/40 animate-bubble-float-3"></div>
                    <div class="absolute left-[70%] top-[30%] w-32 h-32 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/28 via-primary-variant/8 to-transparent border border-white/35 animate-bubble-float-4"></div>
                    <div class="absolute left-[15%] top-[15%] w-6 h-6 rounded-full backdrop-blur-sm bg-white/50 border border-white/60 animate-droplet-1"></div>
                    <div class="absolute left-[35%] top-[25%] w-4 h-4 rounded-full backdrop-blur-sm bg-white/45 border border-white/55 animate-droplet-2"></div>
                    <div class="absolute right-[25%] top-[45%] w-8 h-8 rounded-full backdrop-blur-sm bg-white/50 border border-white/60 animate-droplet-3"></div>
                    <div class="absolute right-[40%] top-[70%] w-4 h-4 rounded-full backdrop-blur-sm bg-white/48 border border-white/58 animate-droplet-4"></div>
                    <div class="absolute left-[55%] top-[55%] w-6 h-6 rounded-full backdrop-blur-sm bg-white/52 border border-white/62 animate-droplet-5"></div>
                </div>

                <!-- Forgot Password Form -->
                <div class="flex relative z-10 flex-1 justify-center items-center px-3 py-6 sm:px-6 sm:py-12">
                    <div class="w-full max-w-md" x-data="forgotPassword()" x-init="init">
                        <!-- Logo/Brand -->
                        <div class="mb-4 text-center sm:mb-8" x-show="show" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                            <div class="inline-flex justify-center items-center mb-3 w-16 h-16 rounded-xl shadow-xl bg-white animate-bounce-slow hover:scale-110 sm:mb-6 sm:w-20 sm:h-20">
                                <p class="text-2xl text-primary animate-pulse-slow sm:text-3xl">3data</p>
                            </div>
                            <h1 class="mb-1 text-xl font-bold text-white sm:mb-2 sm:text-3xl">3dataGh.com</h1>
                            <p class="text-sm text-white/90 sm:text-base">Reset your password</p>
                        </div>
                        
                        <!-- Reset Card -->
                        <div class="p-4 bg-white rounded-xl shadow-xl transition-all duration-500 sm:p-6 sm:rounded-2xl sm:shadow-2xl md:p-8" 
                             x-show="show" 
                             x-transition:enter="transition ease-out duration-700 delay-200" 
                             x-transition:enter-start="opacity-0 translate-y-4" 
                             x-transition:enter-end="opacity-100 translate-y-0">
                            
                            <!-- Info Text -->
                            <div class="mb-5 text-center sm:mb-6" x-show="!submitted">
                                <div class="inline-flex justify-center items-center w-12 h-12 rounded-full bg-primary/10 text-primary mb-3">
                                    <i class="ri-lock-unlock-line text-xl"></i>
                                </div>
                                <h2 class="text-lg font-bold text-gray-800">Forgot your password?</h2>
                                <p class="mt-2 text-xs text-gray-600">Enter your registered email address and we'll send you a verification code to reset your password.</p>
                            </div>
                            
                            <!-- Success Message -->
                            <div x-show="submitted && successMessage" 
                                 x-transition:enter="transition ease-out duration-500" 
                                 class="mb-5 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex gap-3 items-start">
                                    <i class="ri-checkbox-circle-fill text-green-500 text-xl"></i>
                                    <div>
                                        <p class="text-sm font-medium text-green-800">Verification Code Sent!</p>
                                        <p class="text-xs text-green-700 mt-1" x-text="successMessage"></p>
                                        <button @click="goToVerify" class="inline-block mt-3 text-xs font-semibold text-primary-variant hover:text-primary hover:underline">
                                            Continue to Verification →
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Error Message -->
                            <div x-show="errorMessage && !submitted" 
                                 x-transition:enter="transition ease-out duration-300" 
                                 class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                                <div class="flex gap-2 items-center">
                                    <i class="ri-error-warning-line text-red-500"></i>
                                    <p class="text-xs text-red-600" x-text="errorMessage"></p>
                                </div>
                            </div>
                            
                            <!-- Email Form -->
                            <form x-show="!submitted" @submit.prevent="sendResetCode" class="space-y-5">
                                <div class="space-y-1">
                                    <label class="block text-sm font-semibold text-gray-800">Email Address</label>
                                    <div class="relative group">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3">
                                            <i class="text-lg text-gray-400 ri-mail-line group-focus-within:text-primary-variant"></i>
                                        </div>
                                        <input type="email" 
                                               x-model="email" 
                                               placeholder="your@email.com" 
                                               class="py-3 pl-10 w-full text-sm bg-gray-50 rounded-lg border-2 border-gray-200 transition-all duration-300 focus:bg-white focus:ring-2 focus:ring-black focus:border-black focus:scale-[1.02]"
                                               :disabled="isLoading"
                                               required>
                                    </div>
                                    <p class="text-xs text-gray-500">We'll send a 6-digit verification code to this email.</p>
                                </div>
                                
                                <button type="submit" 
                                        :disabled="isLoading"
                                        class="relative px-4 py-3 w-full text-base font-bold rounded-lg shadow-lg transition-all duration-300 transform text-white bg-primary hover:scale-105 hover:shadow-2xl hover:-translate-y-1 disabled:opacity-70 disabled:cursor-not-allowed">
                                    <span x-show="!isLoading">
                                        <i class="mr-1 ri-mail-send-line"></i>
                                        Send Verification Code
                                    </span>
                                    <span x-show="isLoading" class="inline-flex items-center">
                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Sending...
                                    </span>
                                </button>
                            </form>
                            
                            <!-- Divider -->
                            <div class="flex gap-2 items-center my-5" x-show="!submitted">
                                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-gray-300 to-gray-300"></div>
                                <span class="text-xs font-medium text-gray-500">OR</span>
                                <div class="flex-1 h-px bg-gradient-to-l from-transparent via-gray-300 to-gray-300"></div>
                            </div>
                            
                            <!-- Back to Login -->
                            <div class="text-center" x-show="!submitted">
                                <a href="/login" class="inline-flex items-center gap-1 text-sm font-medium text-gray-700 hover:text-primary-variant">
                                    <i class="ri-arrow-left-line"></i>
                                    Back to Sign In
                                </a>
                            </div>
                        </div>
                        
                        <!-- Help Section -->
                        <div class="p-3 mt-4 bg-white/10 backdrop-blur-sm rounded-xl border border-white/20" 
                             x-show="show" 
                             x-transition:enter="transition ease-out duration-700 delay-700">
                            <div class="flex flex-col items-center gap-2 text-center">
                                <div class="flex w-8 h-8 bg-white/20 rounded-full items-center justify-center">
                                    <i class="text-white ri-question-line"></i>
                                </div>
                                <p class="text-xs text-white/90">Need help? Contact <a href="mailto:support@3datagh.com" class="underline">support@3datagh.com</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function forgotPassword() {
            return {
                show: false,
                email: '',
                isLoading: false,
                submitted: false,
                successMessage: '',
                errorMessage: '',
                
                init() {
                    setTimeout(() => { this.show = true; }, 100);
                },
                
                async sendResetCode() {
                    // Reset messages
                    this.errorMessage = '';
                    this.successMessage = '';
                    
                    // Validate email
                    if (!this.email) {
                        this.errorMessage = 'Please enter your email address.';
                        this.triggerShake();
                        return;
                    }
                    
                    if (!this.isValidEmail(this.email)) {
                        this.errorMessage = 'Please enter a valid email address.';
                        this.triggerShake();
                        return;
                    }
                    
                    this.isLoading = true;
                    
                    try {
                        const response = await fetch('/forgot-password/send-code', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ email: this.email })
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.submitted = true;
                            this.successMessage = data.message;
                            // Store email in localStorage for next page
                            localStorage.setItem('reset_email', this.email);
                        } else {
                            this.errorMessage = data.message;
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            }
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        this.errorMessage = 'Unable to send verification code. Please check your connection and try again.';
                    } finally {
                        this.isLoading = false;
                    }
                },
                
                goToVerify() {
                    window.location.href = '/verify-code';
                },
                
                isValidEmail(email) {
                    return /^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/.test(email);
                },
                
                triggerShake() {
                    const card = document.querySelector('.p-4.bg-white');
                    if (card) {
                        card.classList.add('animate-shake');
                        setTimeout(() => {
                            card.classList.remove('animate-shake');
                        }, 500);
                    }
                }
            }
        }
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keywords" content="" />
    <meta name="description" content="Verify your password reset code" />
    <meta name="author" content="Diakonet Solutions" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <meta name="theme-color" content="#002c5f" />
    <link rel="apple-touch-icon" href="https://3datagh.com/logo.png">
    <title>3datagh | Verify Code</title>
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
                        'bubble-rise-1': 'bubbleRise 8s linear infinite',
                        'bubble-rise-2': 'bubbleRise 10s linear infinite 1s',
                        'bubble-float-1': 'bubbleFloat 12s ease-in-out infinite',
                        'droplet-1': 'droplet 5s ease-in-out infinite',
                        'bounce-slow': 'bounce 2s infinite',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'fade-in': 'fadeIn 0.8s ease-out forwards',
                        'shake': 'shake 0.5s cubic-bezier(0.36, 0.07, 0.19, 0.97) both',
                    },
                    keyframes: {
                        float: { '0%,100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-20px)' } },
                        bubbleRise: { '0%': { transform: 'translateY(100vh) scale(0)', opacity: '0' }, '100%': { transform: 'translateY(-100px) scale(1)', opacity: '0' } },
                        bubbleFloat: { '0%,100%': { transform: 'translateX(0px) translateY(0px)' }, '50%': { transform: 'translateX(10px) translateY(-15px)' } },
                        droplet: { '0%,100%': { transform: 'translateY(0px) scale(1)' }, '50%': { transform: 'translateY(-5px) scale(1.1)' } },
                        fadeIn: { '0%': { opacity: '0', transform: 'translateY(10px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                        shake: { '10%,90%': { transform: 'translateX(-1px)' }, '30%,50%,70%': { transform: 'translateX(-3px)' } },
                    },
                },
            },
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        input:focus-visible { outline: none; }
    </style>
</head>
<body class="flex flex-col h-screen bg-gradient-to-bl from-primary to-secondary-dark">
    <main class="flex flex-col flex-grow justify-center items-center">
        <div class="w-full">
            <div class="flex overflow-hidden relative min-h-screen bg-primary">
                <!-- Background -->
                <div class="overflow-hidden absolute inset-0 pointer-events-none">
                    <div class="absolute left-10 top-20 w-64 h-64 rounded-full blur-3xl bg-primary-variant/10 animate-float"></div>
                    <div class="absolute right-10 bottom-20 w-80 h-80 rounded-full blur-3xl bg-primary-variant/10 animate-float-delayed"></div>
                    <div class="absolute left-[10%] bottom-0 w-20 h-20 rounded-full backdrop-blur-md bg-gradient-to-br from-white/40 via-white/20 to-transparent animate-bubble-rise-1"></div>
                    <div class="absolute left-[45%] bottom-0 w-28 h-28 rounded-full backdrop-blur-md bg-gradient-to-br from-white/45 via-white/25 to-transparent animate-bubble-rise-2"></div>
                    <div class="absolute right-[15%] top-[20%] w-32 h-32 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/30 via-primary-variant/10 to-transparent animate-bubble-float-1"></div>
                    <div class="absolute left-[15%] top-[15%] w-6 h-6 rounded-full backdrop-blur-sm bg-white/50 animate-droplet-1"></div>
                    <div class="absolute right-[25%] top-[45%] w-8 h-8 rounded-full backdrop-blur-sm bg-white/50 animate-droplet-1"></div>
                </div>

                <div class="flex relative z-10 flex-1 justify-center items-center px-3 py-6">
                    <div class="w-full max-w-md" x-data="verifyCode()" x-init="init">
                        <div class="mb-4 text-center" x-show="show" x-transition:enter="transition ease-out duration-700">
                            <div class="inline-flex justify-center items-center mb-3 w-16 h-16 rounded-xl shadow-xl bg-white animate-bounce-slow">
                                <p class="text-2xl text-primary animate-pulse-slow">3data</p>
                            </div>
                            <h1 class="mb-1 text-xl font-bold text-white">3dataGh.com</h1>
                            <p class="text-sm text-white/90">Verify your code</p>
                        </div>
                        
                        <div class="p-4 bg-white rounded-xl shadow-xl sm:p-6" x-show="show" x-transition:enter="transition ease-out duration-700 delay-200">
                            <div class="text-center mb-5">
                                <div class="inline-flex justify-center items-center w-12 h-12 rounded-full bg-primary/10 text-primary mb-3">
                                    <i class="ri-mail-verify-line text-xl"></i>
                                </div>
                                <h2 class="text-lg font-bold text-gray-800">Enter Verification Code</h2>
                                <p class="text-xs text-gray-600 mt-1">We sent a 6-digit code to <span x-text="emailDisplay" class="font-semibold"></span></p>
                            </div>
                            
                            <div x-show="errorMessage" class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-xs text-red-600" x-text="errorMessage"></p>
                            </div>
                            
                            <div x-show="successMessage" class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                                <p class="text-xs text-green-600" x-text="successMessage"></p>
                            </div>
                            
                            <div class="space-y-5">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-800 mb-2">6-Digit Code</label>
                                    <input type="text" 
                                           x-model="code"
                                           maxlength="6"
                                           @input="code = code.replace(/[^0-9]/g, '')"
                                           placeholder="000000"
                                           class="w-full px-4 py-3 text-center text-2xl tracking-[0.5em] bg-gray-50 rounded-xl border-2 border-gray-200 focus:border-black focus:ring-2 focus:ring-black transition-all">
                                    <p class="text-xs text-gray-500 mt-2 text-center">Enter the 6-digit code sent to your email</p>
                                </div>
                                
                                <button @click="verifyCode" 
                                        :disabled="isLoading"
                                        class="w-full py-3 bg-primary text-white font-bold rounded-xl hover:scale-105 transition-all disabled:opacity-70">
                                    <span x-show="!isLoading">Verify Code</span>
                                    <span x-show="isLoading">Verifying...</span>
                                </button>
                                
                                <div class="text-center">
                                    <button @click="resendCode" 
                                            :disabled="isResending"
                                            class="text-sm text-primary-variant hover:underline">
                                        <span x-show="!isResending">Resend Code</span>
                                        <span x-show="isResending">Sending...</span>
                                    </button>
                                    <span class="text-gray-400 mx-2">|</span>
                                    <a href="/forgot-password" class="text-sm text-gray-600 hover:text-gray-800">Start Over</a>
                                </div>
                                
                                <div class="text-center pt-2">
                                    <a href="/login" class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-gray-700">
                                        <i class="ri-arrow-left-line"></i> Back to Sign In
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function verifyCode() {
            return {
                show: false,
                code: '',
                isLoading: false,
                isResending: false,
                errorMessage: '',
                successMessage: '',
                emailDisplay: '',
                
                init() {
                    setTimeout(() => { this.show = true; }, 100);
                    const email = localStorage.getItem('reset_email');
                    if (email) {
                        this.emailDisplay = email;
                    } else {
                        // Try to get from session via meta or redirect
                        fetch('/check-reset-session').catch(() => {});
                    }
                },
                
                async verifyCode() {
                    if (!this.code || this.code.length !== 6) {
                        this.errorMessage = 'Please enter a valid 6-digit code.';
                        this.triggerShake();
                        return;
                    }
                    
                    this.isLoading = true;
                    this.errorMessage = '';
                    
                    try {
                        const response = await fetch('/verify-code', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ code: this.code })
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.successMessage = data.message;
                            setTimeout(() => {
                                window.location.href = data.redirect;
                            }, 1000);
                        } else {
                            this.errorMessage = data.message;
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            }
                        }
                    } catch (error) {
                        this.errorMessage = 'Verification failed. Please try again.';
                    } finally {
                        this.isLoading = false;
                    }
                },
                
                async resendCode() {
                    this.isResending = true;
                    this.errorMessage = '';
                    
                    try {
                        const response = await fetch('/resend-code', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            }
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.successMessage = data.message;
                            setTimeout(() => { this.successMessage = ''; }, 3000);
                        } else {
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            } else {
                                this.errorMessage = data.message;
                            }
                        }
                    } catch (error) {
                        this.errorMessage = 'Failed to resend code. Please try again.';
                    } finally {
                        this.isResending = false;
                    }
                },
                
                triggerShake() {
                    const card = document.querySelector('.p-4.bg-white');
                    if (card) {
                        card.classList.add('animate-shake');
                        setTimeout(() => card.classList.remove('animate-shake'), 500);
                    }
                }
            }
        }
    </script>
</body>
</html>
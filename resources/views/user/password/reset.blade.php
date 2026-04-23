<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keywords" content="" />
    <meta name="description" content="Create a new password for your account" />
    <meta name="author" content="Diakonet Solutions" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <meta name="theme-color" content="#002c5f" />
    <link rel="apple-touch-icon" href="https://3datagh.com/logo.png">
    <title>3datagh | Reset Password</title>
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
                        'bubble-rise-1': 'bubbleRise 8s linear infinite',
                        'bubble-float-1': 'bubbleFloat 12s ease-in-out infinite',
                        'droplet-1': 'droplet 5s ease-in-out infinite',
                        'bounce-slow': 'bounce 2s infinite',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'fade-in': 'fadeIn 0.8s ease-out forwards',
                        'shake': 'shake 0.5s cubic-bezier(0.36, 0.07, 0.19, 0.97) both',
                    },
                    keyframes: {
                        float: { '0%,100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-20px)' } },
                        bubbleRise: { '0%': { transform: 'translateY(100vh) scale(0)' }, '100%': { transform: 'translateY(-100px) scale(1)' } },
                        bubbleFloat: { '0%,100%': { transform: 'translateX(0px)' }, '50%': { transform: 'translateX(10px) translateY(-15px)' } },
                        droplet: { '0%,100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-5px) scale(1.1)' } },
                        fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                        shake: { '10%,90%': { transform: 'translateX(-1px)' }, '30%,50%,70%': { transform: 'translateX(-3px)' } },
                    },
                },
            },
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .strength-bar { transition: all 0.3s ease; }
    </style>
</head>
<body class="flex flex-col h-screen bg-gradient-to-bl from-primary to-secondary-dark">
    <main class="flex flex-col flex-grow justify-center items-center">
        <div class="w-full">
            <div class="flex overflow-hidden relative min-h-screen bg-primary">
                <!-- Background -->
                <div class="overflow-hidden absolute inset-0 pointer-events-none">
                    <div class="absolute left-10 top-20 w-64 h-64 rounded-full blur-3xl bg-primary-variant/10 animate-float"></div>
                    <div class="absolute right-10 bottom-20 w-80 h-80 rounded-full blur-3xl bg-primary-variant/10 animate-float"></div>
                    <div class="absolute left-[10%] bottom-0 w-20 h-20 rounded-full backdrop-blur-md bg-gradient-to-br from-white/40 via-white/20 animate-bubble-rise-1"></div>
                    <div class="absolute left-[45%] bottom-0 w-28 h-28 rounded-full backdrop-blur-md bg-gradient-to-br from-white/45 via-white/25 animate-bubble-rise-1"></div>
                    <div class="absolute right-[15%] top-[20%] w-32 h-32 rounded-full backdrop-blur-lg bg-gradient-to-br from-white/30 via-primary-variant/10 animate-bubble-float-1"></div>
                    <div class="absolute left-[15%] top-[15%] w-6 h-6 rounded-full backdrop-blur-sm bg-white/50 animate-droplet-1"></div>
                </div>

                <div class="flex relative z-10 flex-1 justify-center items-center px-3 py-6">
                    <div class="w-full max-w-md" x-data="resetPassword()" x-init="init">
                        <div class="mb-4 text-center" x-show="show" x-transition:enter="transition ease-out duration-700">
                            <div class="inline-flex justify-center items-center mb-3 w-16 h-16 rounded-xl shadow-xl bg-white animate-bounce-slow">
                                <p class="text-2xl text-primary animate-pulse-slow">3data</p>
                            </div>
                            <h1 class="mb-1 text-xl font-bold text-white">3dataGh.com</h1>
                            <p class="text-sm text-white/90">Create new password</p>
                        </div>
                        
                        <div class="p-4 bg-white rounded-xl shadow-xl sm:p-6" x-show="show" x-transition:enter="transition ease-out duration-700 delay-200">
                            <div class="text-center mb-5">
                                <div class="inline-flex justify-center items-center w-12 h-12 rounded-full bg-primary/10 text-primary mb-3">
                                    <i class="ri-lock-password-line text-xl"></i>
                                </div>
                                <h2 class="text-lg font-bold text-gray-800">Reset Your Password</h2>
                                <p class="text-xs text-gray-600 mt-1">Enter a strong password for your account</p>
                            </div>
                            
                            <div x-show="errorMessage" class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-xs text-red-600" x-text="errorMessage"></p>
                            </div>
                            
                            <div class="space-y-5">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-800 mb-2">New Password</label>
                                    <div class="relative">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3">
                                            <i class="text-lg text-gray-400 ri-lock-line"></i>
                                        </div>
                                        <input :type="showPassword ? 'text' : 'password'" 
                                               x-model="password"
                                               @input="checkStrength"
                                               placeholder="Enter new password"
                                               class="py-3 pl-10 pr-10 w-full text-sm bg-gray-50 rounded-xl border-2 border-gray-200 focus:border-black focus:ring-2 focus:ring-black transition-all">
                                        <div class="flex absolute inset-y-0 right-0 items-center pr-3">
                                            <i @click="showPassword = !showPassword" 
                                               :class="showPassword ? 'ri-eye-off-line' : 'ri-eye-line'" 
                                               class="text-lg text-gray-400 cursor-pointer hover:text-primary"></i>
                                        </div>
                                    </div>
                                    <!-- Password Strength Indicator -->
                                    <div class="mt-2">
                                        <div class="flex gap-1 h-1.5">
                                            <div class="flex-1 rounded-full strength-bar" :class="strengthClass[0]"></div>
                                            <div class="flex-1 rounded-full strength-bar" :class="strengthClass[1]"></div>
                                            <div class="flex-1 rounded-full strength-bar" :class="strengthClass[2]"></div>
                                            <div class="flex-1 rounded-full strength-bar" :class="strengthClass[3]"></div>
                                        </div>
                                        <p class="text-xs mt-1" :class="strengthTextColor" x-text="strengthText"></p>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Minimum 8 characters with letters and numbers</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-800 mb-2">Confirm Password</label>
                                    <div class="relative">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3">
                                            <i class="text-lg text-gray-400 ri-lock-line"></i>
                                        </div>
                                        <input :type="showConfirmPassword ? 'text' : 'password'" 
                                               x-model="password_confirmation"
                                               placeholder="Confirm new password"
                                               class="py-3 pl-10 pr-10 w-full text-sm bg-gray-50 rounded-xl border-2 border-gray-200 focus:border-black focus:ring-2 focus:ring-black transition-all">
                                        <div class="flex absolute inset-y-0 right-0 items-center pr-3">
                                            <i @click="showConfirmPassword = !showConfirmPassword" 
                                               :class="showConfirmPassword ? 'ri-eye-off-line' : 'ri-eye-line'" 
                                               class="text-lg text-gray-400 cursor-pointer hover:text-primary"></i>
                                        </div>
                                    </div>
                                    <p x-show="password && password_confirmation && password !== password_confirmation" class="text-xs text-red-500 mt-1">
                                        <i class="ri-error-warning-line"></i> Passwords do not match
                                    </p>
                                </div>
                                
                                <button @click="resetPassword" 
                                        :disabled="isLoading"
                                        class="w-full py-3 bg-primary text-white font-bold rounded-xl hover:scale-105 transition-all disabled:opacity-70">
                                    <span x-show="!isLoading">Reset Password</span>
                                    <span x-show="isLoading">Resetting...</span>
                                </button>
                                
                                <div class="text-center">
                                    <a href="/login" class="inline-flex items-center gap-1 text-sm text-gray-600 hover:text-gray-800">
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
        function resetPassword() {
            return {
                show: false,
                password: '',
                password_confirmation: '',
                isLoading: false,
                errorMessage: '',
                showPassword: false,
                showConfirmPassword: false,
                strength: 0,
                
                get strengthClass() {
                    const s = this.strength;
                    return [
                        s >= 1 ? 'bg-red-500' : 'bg-gray-200',
                        s >= 2 ? 'bg-orange-500' : 'bg-gray-200',
                        s >= 3 ? 'bg-yellow-500' : 'bg-gray-200',
                        s >= 4 ? 'bg-green-500' : 'bg-gray-200'
                    ];
                },
                
                get strengthText() {
                    const s = this.strength;
                    if (s === 0) return 'Enter a password';
                    if (s === 1) return 'Weak';
                    if (s === 2) return 'Fair';
                    if (s === 3) return 'Good';
                    return 'Strong';
                },
                
                get strengthTextColor() {
                    const s = this.strength;
                    if (s === 1) return 'text-red-500';
                    if (s === 2) return 'text-orange-500';
                    if (s === 3) return 'text-yellow-600';
                    if (s === 4) return 'text-green-600';
                    return 'text-gray-500';
                },
                
                init() {
                    setTimeout(() => { this.show = true; }, 100);
                    // Check if we have reset session
                    fetch('/check-reset-session', {
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                    }).then(res => res.json()).then(data => {
                        if (!data.valid) {
                            window.location.href = '/forgot-password';
                        }
                    }).catch(() => {});
                },
                
                checkStrength() {
                    let score = 0;
                    if (this.password.length >= 8) score++;
                    if (this.password.length >= 12) score++;
                    if (/[A-Z]/.test(this.password)) score++;
                    if (/[0-9]/.test(this.password)) score++;
                    if (/[^A-Za-z0-9]/.test(this.password)) score++;
                    this.strength = Math.min(4, Math.max(0, score - 1));
                },
                
                async resetPassword() {
                    this.errorMessage = '';
                    
                    if (!this.password) {
                        this.errorMessage = 'Please enter a new password.';
                        this.triggerShake();
                        return;
                    }
                    
                    if (this.password.length < 8) {
                        this.errorMessage = 'Password must be at least 8 characters.';
                        this.triggerShake();
                        return;
                    }
                    
                    if (this.password !== this.password_confirmation) {
                        this.errorMessage = 'Passwords do not match.';
                        this.triggerShake();
                        return;
                    }
                    
                    this.isLoading = true;
                    
                    try {
                        const response = await fetch('/reset-password', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                password: this.password,
                                password_confirmation: this.password_confirmation
                            })
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            alert(data.message);
                            localStorage.removeItem('reset_email');
                            window.location.href = data.redirect;
                        } else {
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            } else {
                                this.errorMessage = data.message;
                            }
                        }
                    } catch (error) {
                        this.errorMessage = 'Unable to reset password. Please try again.';
                    } finally {
                        this.isLoading = false;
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
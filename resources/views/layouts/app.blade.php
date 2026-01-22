<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'eKash System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- External Scripts -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    
    <!-- Sidebar Layout Function (must be before Alpine initializes) -->
    <script>
        function sidebarLayout() {
            return {
                sidebarOpen: localStorage.getItem('sidebarOpen') === 'true' ? true : false,
                
                init() {
                    // Watch for changes and persist to localStorage
                    this.$watch('sidebarOpen', (value) => {
                        localStorage.setItem('sidebarOpen', value);
                    });
                },
                
                toggleSidebar() {
                    this.sidebarOpen = !this.sidebarOpen;
                    localStorage.setItem('sidebarOpen', this.sidebarOpen);
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-secondary-50 via-white to-secondary-50 overflow-hidden">
    <!-- Page Preloader -->
    <div id="pagePreloader" class="fixed inset-0 bg-gradient-to-br from-primary-600 via-accent-600 to-primary-700 z-50 flex flex-col items-center justify-center opacity-0 pointer-events-none">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
        </div>
        
        <!-- Content -->
        <div class="relative z-10 text-center">
            <!-- Logo -->
            <div class="mb-8">
                <div class="w-20 h-20 mx-auto bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center animate-bounce">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3m0 0V7m0 5v5m0 0h5m-5 0H7" />
                    </svg>
                </div>
            </div>
            
            <!-- Text -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-white mb-2">eKash</h1>
                <p id="preloaderMessage" class="text-white/80 text-lg font-medium">Loading your dashboard</p>
            </div>
            
            <!-- Animated Loader -->
            <div class="flex items-center justify-center gap-2">
                <div class="w-3 h-3 bg-white rounded-full animate-bounce" style="animation-delay: 0s"></div>
                <div class="w-3 h-3 bg-white rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                <div class="w-3 h-3 bg-white rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
            </div>
            
            <!-- Progress Bar -->
            <div class="mt-8 w-32 h-1 bg-white/20 rounded-full overflow-hidden">
                <div class="h-full bg-white rounded-full animate-pulse" style="animation: slideInOut 2s ease-in-out infinite"></div>
            </div>
        </div>
    </div>
    <div x-data="sidebarLayout()" class="flex h-screen w-screen overflow-hidden">
        <!-- Sidebar -->
        @include('layouts.sidebar-new')

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden transition-all duration-300 min-w-0">
            <!-- Header (Desktop & Mobile) -->
            <header class="bg-white/90 backdrop-blur-md border-b border-secondary-200 sticky top-0 z-40 h-16">
                <div class="px-4 sm:px-6 lg:px-8 flex items-center justify-between h-full min-w-0">
                    <div class="flex items-center gap-4 min-w-0">
                        <button class="lg:hidden p-2 text-secondary-600 hover:text-primary-600 transition-colors flex-shrink-0" @click="sidebarOpen = !sidebarOpen">
                            <i data-feather="menu" class="w-6 h-6"></i>
                        </button>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 flex-shrink-0">
                            <span class="text-xl font-extrabold bg-gradient-primary bg-clip-text text-transparent">eKash</span>
                        </a>
                    </div>
                    
                    <!-- Profile Section -->
                    <div class="flex items-center gap-3">
                        @php
                            $user = auth()->user();
                            $avatarUrl = $user && isset($user->avatar) && $user->avatar ? asset('storage/' . $user->avatar) : null;
                            $initials = $user ? collect(explode(' ', $user->name))->map(fn($n) => strtoupper($n[0] ?? ''))->join('') : 'U';
                            $currentLocale = session('locale', app()->getLocale());
                        @endphp
                        
                        <!-- Language Switcher -->
                        <div class="relative" x-data="{ langOpen: false }">
                            <button @click="langOpen = !langOpen" @keydown.escape="langOpen = false" class="flex items-center justify-center gap-1 px-3 py-2 rounded-lg border border-secondary-200 hover:bg-secondary-50 transition-colors text-sm font-medium text-secondary-700 flex-shrink-0">
                                <i data-feather="globe" class="w-4 h-4"></i>
                                <span class="hidden sm:inline">{{ $currentLocale === 'sw' ? 'Sw' : 'En' }}</span>
                            </button>
                            
                            <!-- Language Dropdown -->
                            <div x-show="langOpen" @click.away="langOpen = false" x-cloak class="absolute top-10 right-0 w-32 bg-white rounded-lg shadow-xl py-2 z-40 border border-secondary-100">
                                <a href="{{ route('lang.switch', 'en') }}" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-50 transition-colors text-sm {{ $currentLocale === 'en' ? 'bg-primary-50 text-primary-700 font-semibold' : '' }}">
                                    <span class="text-lg">🇺🇸</span>
                                    <span>English</span>
                                </a>
                                <a href="{{ route('lang.switch', 'sw') }}" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-50 transition-colors text-sm {{ $currentLocale === 'sw' ? 'bg-primary-50 text-primary-700 font-semibold' : '' }}">
                                    <span class="text-lg">🇹🇿</span>
                                    <span>Swahili</span>
                                </a>
                            </div>
                        </div>
                        
                        <div class="hidden sm:flex flex-col items-end">
                            <p class="text-sm font-medium text-secondary-900">{{ $user->name ?? 'User' }}</p>
                            <p class="text-xs text-secondary-500">{{ $user->email ?? 'user@example.com' }}</p>
                        </div>
                        
                        <div class="relative" x-data="{ profileOpen: false }">
                            <button @click="profileOpen = !profileOpen" @keydown.escape="profileOpen = false" class="flex items-center justify-center w-10 h-10 rounded-full border-2 border-primary-200 hover:bg-secondary-100 transition-colors flex-shrink-0">
                                @if($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="Profile" class="w-full h-full rounded-full object-cover" />
                                @else
                                    <span class="text-sm font-bold text-primary-700">{{ $initials }}</span>
                                @endif
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="profileOpen" @click.away="profileOpen = false" x-cloak class="absolute top-12 right-0 w-56 bg-white rounded-lg shadow-xl py-2 z-40 border border-secondary-100">
                                <div class="px-4 py-3 border-b border-secondary-100">
                                    <p class="text-sm font-semibold text-secondary-900">{{ $user->name ?? 'User' }}</p>
                                    <p class="text-xs text-secondary-500">{{ $user->email ?? 'user@example.com' }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" @click="profileOpen = false" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-50 transition-colors text-sm">
                                    <i data-feather="settings" class="w-4 h-4"></i> 
                                    <span>{{ __('messages.profile_settings') }}</span>
                                </a>
                                <a href="{{ route('profile.edit') }}#security" @click="profileOpen = false" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-50 transition-colors text-sm">
                                    <i data-feather="lock" class="w-4 h-4"></i> 
                                    <span>{{ __('messages.security') }}</span>
                                </a>
                                <a href="{{ route('profile.edit') }}#notifications" @click="profileOpen = false" class="flex items-center gap-2 px-4 py-2 text-secondary-700 hover:bg-secondary-50 transition-colors text-sm">
                                    <i data-feather="bell" class="w-4 h-4"></i> 
                                    <span>{{ __('messages.notifications') }}</span>
                                </a>
                                <div class="border-t border-secondary-100 my-2"></div>
                                <form method="POST" action="{{ route('logout') }}" class="w-full">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-2 w-full px-4 py-2 text-danger-600 hover:bg-danger-50 transition-colors text-sm">
                                        <i data-feather="log-out" class="w-4 h-4"></i> 
                                        <span>{{ __('messages.logout') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </header>

            <!-- Page Header (optional) -->
            @isset($header)
            <div class="bg-white/70 backdrop-blur-md border-b border-secondary-200 overflow-x-hidden">
                <div class="px-4 sm:px-6 lg:px-8 py-6 min-w-0">
                    <div class="flex items-center justify-between">
                        <div>{{ $header }}</div>
                        @isset($actions)
                        <div class="flex items-center gap-3">{{ $actions }}</div>
                        @endisset
                    </div>
                </div>
            </div>
            @endisset

            <!-- Main Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto">
                <div class="px-4 sm:px-6 lg:px-8 py-8 min-w-0">
                    {{ $slot }}
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white/90 border-t border-secondary-200 py-4 mt-auto overflow-x-hidden">
                <div class="px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-2 text-sm text-secondary-500 min-w-0">
                    <div>&copy; {{ date('Y') }} eKash Microfinance. All rights reserved.</div>
                    <div class="flex gap-4">
                        <a href="#" class="hover:text-primary-600">About</a>
                        <a href="#" class="hover:text-primary-600">Contact</a>
                        <a href="#" class="hover:text-primary-600">Help</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Toast Notifications -->
    <x-toast />

    @stack('scripts')

    <script>
        // Preloader functionality - for logout only in authenticated layout
        const preloader = document.getElementById('pagePreloader');
        const preloaderMessage = document.getElementById('preloaderMessage');
        let preloaderTimer = null;
        
        // Function to show preloader
        function showPreloader(message = 'Loading your dashboard') {
            if (!preloader) return;
            
            // Clear any existing timer
            if (preloaderTimer) {
                clearTimeout(preloaderTimer);
            }
            
            // Update message
            if (preloaderMessage) {
                preloaderMessage.textContent = message;
            }
            
            preloader.classList.remove('opacity-0', 'pointer-events-none');
            preloader.classList.add('opacity-100');
        }
        
        // Function to hide preloader with minimum display time
        function hidePreloader() {
            if (!preloader) return;
            
            preloaderTimer = setTimeout(() => {
                preloader.classList.remove('opacity-100');
                preloader.classList.add('opacity-0', 'pointer-events-none');
            }, 300);
        }
        
        // Hide preloader when page fully loads
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', hidePreloader);
            window.addEventListener('load', hidePreloader);
        } else {
            hidePreloader();
        }
        
        // Show preloader on logout - detect both form submission and button clicks
        document.addEventListener('DOMContentLoaded', function() {
            // Find logout buttons and forms
            const logoutForms = document.querySelectorAll('form[action*="logout"]');
            logoutForms.forEach(form => {
                // Listen for form submission
                form.addEventListener('submit', function(e) {
                    showPreloader('Have a nice time welcome again');
                });
                
                // Also listen for button clicks within the form
                const buttons = form.querySelectorAll('button');
                buttons.forEach(button => {
                    button.addEventListener('click', function() {
                        // Small delay to allow form processing
                        setTimeout(() => {
                            showPreloader('Have a nice time welcome again');
                        }, 50);
                    });
                });
            });
        });
        
        // Fallback: Generic form submission detection
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const action = form.getAttribute('action');
            
            // Check if this is a logout form
            if (action && (action.includes('logout') || action.includes('/logout'))) {
                showPreloader('Have a nice time welcome again');
            }
        }, true);
        
        // Initialize feather icons on page load and after any DOM changes
        function initFeatherIcons() {
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        }
        
        // Initial setup
        document.addEventListener('DOMContentLoaded', initFeatherIcons);
        
        // Reinitialize after Alpine renders
        document.addEventListener('alpine:updated', initFeatherIcons);
        
        // Also initialize immediately in case DOM is already ready
        initFeatherIcons();

        // Watch for DOM changes using MutationObserver
        const observer = new MutationObserver(() => {
            initFeatherIcons();
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true,
            attributes: false,
            characterData: false
        });

        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                window.dispatchEvent(new CustomEvent('show-toast', { 
                    detail: { message: '{{ session('success') }}', type: 'success' } 
                }));
            @endif
            @if(session('error'))
                window.dispatchEvent(new CustomEvent('show-toast', { 
                    detail: { message: '{{ session('error') }}', type: 'error' } 
                }));
            @endif
            @if(session('warning'))
                window.dispatchEvent(new CustomEvent('show-toast', { 
                    detail: { message: '{{ session('warning') }}', type: 'warning' } 
                }));
            @endif
        });
    </script>
    
    <!-- Preloader Animations -->
    <style>
        @keyframes slideInOut {
            0%, 100% {
                width: 0%;
            }
            50% {
                width: 100%;
            }
        }
        
        #pagePreloader {
            transition: opacity 0.3s ease-out;
        }
        
        #pagePreloader.opacity-0 {
            opacity: 0;
        }
        
        #pagePreloader.opacity-100 {
            opacity: 1;
        }
    </style>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Preloader Functions -->
        <script>
            function showPreloader() {
                const preloader = document.getElementById('loginPreloader');
                if (!preloader) return;
                preloader.classList.remove('opacity-0', 'pointer-events-none');
                preloader.classList.add('opacity-100');
                preloader.style.display = 'flex';
            }
            
            function hidePreloader() {
                const preloader = document.getElementById('loginPreloader');
                if (!preloader) return;
                setTimeout(() => {
                    preloader.classList.remove('opacity-100');
                    preloader.classList.add('opacity-0', 'pointer-events-none');
                    preloader.style.display = 'none';
                }, 300);
            }
        </script>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Login Preloader -->
        <div id="loginPreloader" class="fixed inset-0 bg-gradient-to-br from-primary-600 via-accent-600 to-primary-700 z-50 flex flex-col items-center justify-center opacity-0 pointer-events-none hidden">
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
                    <p class="text-white/80 text-lg font-medium">Authenticating user</p>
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
        
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
        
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
            
            #loginPreloader {
                transition: opacity 0.3s ease-out;
            }
            
            #loginPreloader.opacity-0 {
                opacity: 0;
            }
            
            #loginPreloader.opacity-100 {
                opacity: 1;
            }
        </style>
        
        <!-- Login Form Preloader Trigger -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Find all forms and add preloader to login/authentication forms
                const forms = document.querySelectorAll('form');
                forms.forEach(form => {
                    const action = form.getAttribute('action');
                    // Trigger preloader on login form submission
                    if (action && (action.includes('login') || action.includes('auth'))) {
                        form.addEventListener('submit', function() {
                            showPreloader();
                        });
                    }
                });
                
                // Hide preloader when page loads
                hidePreloader();
            });
            
            // Hide preloader if page loads
            window.addEventListener('load', hidePreloader);
        </script>
    </body>
</html>

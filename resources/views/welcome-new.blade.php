<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'eKash - Loan Management System') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-secondary-50 via-white to-primary-50">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-accent-400 via-info-400 to-primary-400/80 backdrop-blur-md border-b border-info-200 sticky top-0 z-40 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 bg-gradient-accent rounded-xl flex items-center justify-center shadow-glow">
                        <i data-feather="dollar-sign" class="w-7 h-7 text-white"></i>
                    </div>
                    <span class="text-2xl font-extrabold bg-gradient-to-r from-primary-600 via-accent-500 to-info-500 bg-clip-text text-transparent group-hover:scale-105 transition-transform duration-200 flex items-center gap-2">
                        <i data-feather="zap" class="w-6 h-6 text-accent-400"></i>
                        eKash
                    </span>
                </a>
                @if (Route::has('login'))
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-success-500 to-accent-500 hover:from-accent-500 hover:to-success-500 text-white rounded-xl shadow-md transition-all font-semibold">
                            <i data-feather="arrow-right-circle" class="w-5 h-5"></i>
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 text-info-700 hover:text-accent-700 font-semibold">
                            <i data-feather="log-in" class="w-5 h-5"></i>
                            Login
                        </a>
                        @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-primary-500 to-accent-500 hover:from-accent-500 hover:to-primary-500 text-white rounded-xl shadow-md transition-all font-semibold">
                            <i data-feather="user-plus" class="w-5 h-5"></i>
                            Register
                        </a>
                        @endif
                    @endauth
                </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="space-y-8">
                <div class="space-y-4">
                    <h1 class="text-5xl lg:text-6xl font-bold text-secondary-900 leading-tight">
                        Smart Loan Management System
                    </h1>
                    <p class="text-xl text-secondary-600">
                        Streamline your lending operations with eKash. Manage members, disburse loans, track repayments, and generate comprehensive reports—all in one professional platform.
                    </p>
                </div>

                <!-- Features -->
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-success-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-feather="check" class="w-4 h-4 text-success-600"></i>
                        </div>
                        <span class="text-secondary-700">Member Management & KYC</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-success-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-feather="check" class="w-4 h-4 text-success-600"></i>
                        </div>
                        <span class="text-secondary-700">Automated Loan Disbursement</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-success-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-feather="check" class="w-4 h-4 text-success-600"></i>
                        </div>
                        <span class="text-secondary-700">Payment Tracking & Scheduling</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-success-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-feather="check" class="w-4 h-4 text-success-600"></i>
                        </div>
                        <span class="text-secondary-700">Advanced Analytics & Reports</span>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-gradient-primary text-white rounded-lg hover:shadow-lg transition-all hover:scale-105 font-semibold">
                        <i data-feather="arrow-right" class="w-5 h-5"></i>
                        Go to Dashboard
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-gradient-primary text-white rounded-lg hover:shadow-lg transition-all hover:scale-105 font-semibold">
                        <i data-feather="log-in" class="w-5 h-5"></i>
                        Get Started
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-8 py-3 border-2 border-primary-600 text-primary-600 rounded-lg hover:bg-primary-50 transition-all font-semibold">
                        <i data-feather="user-plus" class="w-5 h-5"></i>
                        Create Account
                    </a>
                    @endauth
                </div>
            </div>

            <!-- Right Side - Illustration/Cards -->
            <div class="relative h-96 lg:h-full">
                <div class="absolute inset-0 bg-gradient-to-br from-primary-500/10 to-accent-500/10 rounded-3xl"></div>
                
                <!-- Floating Cards -->
                <div class="absolute top-0 right-0 w-72 bg-white rounded-xl shadow-lg p-6 border border-secondary-200">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                            <i data-feather="users" class="w-6 h-6 text-primary-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-secondary-500">Total Members</p>
                            <p class="text-2xl font-bold text-secondary-900">1,250+</p>
                        </div>
                    </div>
                </div>

                <div class="absolute bottom-12 left-0 w-72 bg-white rounded-xl shadow-lg p-6 border border-secondary-200">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-accent-100 rounded-lg flex items-center justify-center">
                            <i data-feather="trending-up" class="w-6 h-6 text-accent-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-secondary-500">Total Disbursed</p>
                            <p class="text-2xl font-bold text-secondary-900">₦250M+</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="mt-20 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow-card p-6 border border-secondary-200 hover:shadow-lg transition-all">
                <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                    <i data-feather="users" class="w-6 h-6 text-primary-600"></i>
                </div>
                <h3 class="font-semibold text-secondary-900 mb-2">Member Management</h3>
                <p class="text-sm text-secondary-600">Easily add and manage member profiles with complete information.</p>
            </div>

            <div class="bg-white rounded-lg shadow-card p-6 border border-secondary-200 hover:shadow-lg transition-all">
                <div class="w-12 h-12 bg-accent-100 rounded-lg flex items-center justify-center mb-4">
                    <i data-feather="briefcase" class="w-6 h-6 text-accent-600"></i>
                </div>
                <h3 class="font-semibold text-secondary-900 mb-2">Loan Disbursement</h3>
                <p class="text-sm text-secondary-600">Streamlined process for quick and secure loan disbursement.</p>
            </div>

            <div class="bg-white rounded-lg shadow-card p-6 border border-secondary-200 hover:shadow-lg transition-all">
                <div class="w-12 h-12 bg-success-100 rounded-lg flex items-center justify-center mb-4">
                    <i data-feather="credit-card" class="w-6 h-6 text-success-600"></i>
                </div>
                <h3 class="font-semibold text-secondary-900 mb-2">Repayment Tracking</h3>
                <p class="text-sm text-secondary-600">Monitor payment schedules and repayment status in real-time.</p>
            </div>

            <div class="bg-white rounded-lg shadow-card p-6 border border-secondary-200 hover:shadow-lg transition-all">
                <div class="w-12 h-12 bg-warning-100 rounded-lg flex items-center justify-center mb-4">
                    <i data-feather="bar-chart-2" class="w-6 h-6 text-warning-600"></i>
                </div>
                <h3 class="font-semibold text-secondary-900 mb-2">Analytics & Reports</h3>
                <p class="text-sm text-secondary-600">Comprehensive dashboards and detailed reports for insights.</p>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-secondary-200 bg-white/50 backdrop-blur-md mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center text-secondary-600">
                <p>&copy; {{ date('Y') }} eKash Loan Management System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        feather.replace();
    </script>
</body>
</html>

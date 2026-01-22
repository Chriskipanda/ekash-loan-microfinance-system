<div class="flex h-screen bg-secondary-950" x-data="{ sidebarOpen: true }">
    <!-- Sidebar -->
    <div 
        :class="sidebarOpen ? 'w-64' : 'w-20'"
        class="bg-slate-900 border-r border-slate-800 transition-all duration-300 flex flex-col overflow-hidden"
    >
        <!-- Sidebar Header -->
        <div class="h-16 border-b border-slate-800 flex items-center justify-between px-4 py-4">
            <div x-show="sidebarOpen" class="flex items-center gap-3 flex-1 min-w-0">
                <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-600 rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="text-white font-bold text-sm">E</span>
                </div>
                <span class="text-white font-bold text-lg truncate">eKash</span>
            </div>
            
            <!-- Toggle Button -->
            <button 
                @click="sidebarOpen = !sidebarOpen"
                class="p-2 hover:bg-slate-800 rounded-lg transition-colors text-slate-400 hover:text-white ml-auto"
                :title="sidebarOpen ? 'Collapse' : 'Expand'"
            >
                <svg x-show="sidebarOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <svg x-show="!sidebarOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>

        <!-- Navigation Items -->
        <nav class="flex-1 overflow-y-auto py-6 px-3">
            <div class="space-y-2">
                <!-- Dashboard -->
                <a 
                    href="{{ route('dashboard') }}"
                    :class="request()->routeIs('dashboard') ? 'bg-primary-600 text-white border-l-2 border-primary-400' : 'text-slate-400 hover:text-white hover:bg-slate-800 border-l-2 border-transparent'"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200"
                >
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 13l4-8m4 8V9" />
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Dashboard</span>
                </a>

                <!-- Loans -->
                <a 
                    href="{{ route('loans.index') }}"
                    :class="request()->routeIs('loans.*') ? 'bg-primary-600 text-white border-l-2 border-primary-400' : 'text-slate-400 hover:text-white hover:bg-slate-800 border-l-2 border-transparent'"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200"
                >
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Loans</span>
                </a>

                <!-- Members -->
                <a 
                    href="{{ route('members.index') }}"
                    :class="request()->routeIs('members.*') ? 'bg-primary-600 text-white border-l-2 border-primary-400' : 'text-slate-400 hover:text-white hover:bg-slate-800 border-l-2 border-transparent'"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200"
                >
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 8.048M7 16H5a2 2 0 00-2 2v4h4m10 0h2a2 2 0 002-2v-4m-6 0a4 4 0 110-8.048m0 0a4 4 0 110 8.048M15 20H9" />
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Members</span>
                </a>

                <!-- Repayments -->
                <a 
                    href="{{ route('dashboard') }}"
                    :class="request()->routeIs('repayments.*') ? 'bg-primary-600 text-white border-l-2 border-primary-400' : 'text-slate-400 hover:text-white hover:bg-slate-800 border-l-2 border-transparent'"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200"
                >
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Repayments</span>
                </a>

                <!-- Reports -->
                <a 
                    href="{{ route('dashboard') }}"
                    :class="request()->routeIs('reports.*') ? 'bg-primary-600 text-white border-l-2 border-primary-400' : 'text-slate-400 hover:text-white hover:bg-slate-800 border-l-2 border-transparent'"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200"
                >
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Reports</span>
                </a>

                <!-- Settings -->
                <a 
                    href="{{ route('dashboard') }}"
                    :class="request()->routeIs('settings.*') ? 'bg-primary-600 text-white border-l-2 border-primary-400' : 'text-slate-400 hover:text-white hover:bg-slate-800 border-l-2 border-transparent'"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200"
                >
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Settings</span>
                </a>
            </div>
        </nav>

        <!-- Sidebar Footer - User Profile -->
        <div class="border-t border-slate-800 p-4">
            <div class="flex items-center gap-3" :class="!sidebarOpen && 'justify-center'">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-white font-semibold text-sm">{{ auth()->user()->name[0] ?? 'U' }}</span>
                </div>
                <div x-show="sidebarOpen" class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name ?? 'User' }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email ?? 'user@example.com' }}</p>
                </div>
            </div>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}" x-show="sidebarOpen" class="mt-4">
                @csrf
                <button 
                    type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition-colors duration-200"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Navigation Bar -->
        <div class="h-16 bg-white border-b border-secondary-200 flex items-center px-6">
            <div class="flex-1">
                <h2 class="text-lg font-semibold text-secondary-900">
                    @if(request()->routeIs('dashboard'))
                        Dashboard
                    @elseif(request()->routeIs('loans.*'))
                        Loans Management
                    @elseif(request()->routeIs('members.*'))
                        Members Management
                    @else
                        Welcome
                    @endif
                </h2>
            </div>
            <div class="flex items-center gap-4">
                <!-- Notifications Icon -->
                <button class="text-secondary-600 hover:text-secondary-900 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </button>
                <!-- Help Icon -->
                <button class="text-secondary-600 hover:text-secondary-900 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Page Content -->
        <div class="flex-1 overflow-auto bg-secondary-50">
            <div class="p-6">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>

<script>
    // Feather Icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
</script>

<aside :class="{ 'w-64': sidebarOpen, 'w-20': !sidebarOpen }" class="relative flex flex-col transition-all duration-300 bg-slate-900 border-r border-slate-800 overflow-hidden flex-shrink-0">
    
    <!-- Logo/Header Section -->
    <div class="flex items-center h-16 px-3 border-b border-slate-800 gap-2">
        <div class="flex items-center gap-2 min-w-0 flex-1">
            <!-- Logo Icon -->
            <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3m0 0V7m0 5v5m0 0h5m-5 0H7" />
                </svg>
            </div>
            <!-- Logo Text -->
            <div :class="sidebarOpen ? 'block' : 'hidden'" class="transition-opacity duration-300 min-w-0">
                <div class="text-lg font-bold text-white truncate">eKash</div>
                <div class="text-xs text-slate-400 truncate">Loan System</div>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 py-6 px-2 space-y-2 overflow-hidden">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           :title="!sidebarOpen ? 'Dashboard' : ''"
           class="group relative flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-slate-800 border-l-4 border-indigo-500 text-indigo-400' : 'text-slate-300 hover:bg-slate-800 border-l-4 border-transparent hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h4a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h4a2 2 0 012 2v4a2 2 0 01-2 2h-4a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h4a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zm10 0a2 2 0 012-2h4a2 2 0 012 2v4a2 2 0 01-2 2h-4a2 2 0 01-2-2v-4z" />
            </svg>
            <span :class="sidebarOpen ? 'block' : 'hidden'" class="text-base font-medium truncate transition-opacity duration-300">
                {{ __('messages.dashboard') }}
            </span>
            <!-- Tooltip for collapsed state -->
            <div x-show="!sidebarOpen" class="absolute left-20 px-3 py-1 bg-slate-800 text-white text-sm rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none">
                {{ __('messages.dashboard') }}
            </div>
        </a>

        <!-- Members -->
        <a href="{{ route('members.index') }}" 
           :title="!sidebarOpen ? 'Members' : ''"
           class="group relative flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('members.*') ? 'bg-slate-800 border-l-4 border-indigo-500 text-indigo-400' : 'text-slate-300 hover:bg-slate-800 border-l-4 border-transparent hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 8.308 4 4 0 010-8.308M21 21H3c0-1.657.895-3.495 2.981-4.694C7.057 15.348 9.565 15 12 15c2.435 0 4.943.348 6.019 1.306C20.105 17.505 21 19.343 21 21z" />
            </svg>
            <span :class="sidebarOpen ? 'block' : 'hidden'" class="text-base font-medium truncate transition-opacity duration-300">
                {{ __('messages.members') }}
            </span>
            <!-- Tooltip for collapsed state -->
            <div x-show="!sidebarOpen" class="absolute left-20 px-3 py-1 bg-slate-800 text-white text-sm rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none">
                {{ __('messages.members') }}
            </div>
        </a>

        <!-- Loans -->
        <a href="{{ route('loans.index') }}" 
           :title="!sidebarOpen ? 'Loans' : ''"
           class="group relative flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('loans.*') ? 'bg-slate-800 border-l-4 border-indigo-500 text-indigo-400' : 'text-slate-300 hover:bg-slate-800 border-l-4 border-transparent hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2zM3 5h18M8 10h2v6H8zm6-1h2v7h-2zm6 1h2v6h-2z" />
            </svg>
            <span :class="sidebarOpen ? 'block' : 'hidden'" class="text-base font-medium truncate transition-opacity duration-300">
                {{ __('messages.loans') }}
            </span>
            <!-- Tooltip for collapsed state -->
            <div x-show="!sidebarOpen" class="absolute left-20 px-3 py-1 bg-slate-800 text-white text-sm rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none">
                {{ __('messages.loans') }}
            </div>
        </a>

        <!-- Repayments -->
        <a href="{{ route('repayments.index') }}" 
           :title="!sidebarOpen ? 'Repayments' : ''"
           class="group relative flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('repayments.*') ? 'bg-slate-800 border-l-4 border-indigo-500 text-indigo-400' : 'text-slate-300 hover:bg-slate-800 border-l-4 border-transparent hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span :class="sidebarOpen ? 'block' : 'hidden'" class="text-base font-medium truncate transition-opacity duration-300">
                {{ __('messages.repayments') }}
            </span>
            <!-- Tooltip for collapsed state -->
            <div x-show="!sidebarOpen" class="absolute left-20 px-3 py-1 bg-slate-800 text-white text-sm rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none">
                {{ __('messages.repayments') }}
            </div>
        </a>

        <!-- Reports -->
        <a href="{{ route('reports.index') }}" 
           :title="!sidebarOpen ? 'Reports' : ''"
           class="group relative flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('reports.*') ? 'bg-slate-800 border-l-4 border-indigo-500 text-indigo-400' : 'text-slate-300 hover:bg-slate-800 border-l-4 border-transparent hover:text-white' }}"
           :class="!sidebarOpen && 'justify-center'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span :class="sidebarOpen ? 'block' : 'hidden'" class="text-base font-medium truncate transition-opacity duration-300">
                {{ __('messages.reports') }}
            </span>
            <!-- Tooltip for collapsed state -->
            <div x-show="!sidebarOpen" class="absolute left-20 px-3 py-1 bg-slate-800 text-white text-sm rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none">
                {{ __('messages.reports') }}
            </div>
        </a>
    </nav>

    <!-- User Profile Footer Section -->
    <div class="mt-auto px-2 py-3 border-t border-slate-800 space-y-3">
        <!-- User Card -->
        <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-slate-800/50 hover:bg-slate-800 transition-colors duration-200">
            @php
                $user = auth()->user();
                $initials = $user ? collect(explode(' ', $user->name))->map(fn($n) => strtoupper($n[0] ?? ''))->join('') : 'U';
            @endphp
            <!-- Avatar -->
            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center border border-indigo-300">
                <span class="text-sm font-bold text-white">{{ $initials }}</span>
            </div>
            <!-- User Info -->
            <div :class="sidebarOpen ? 'block' : 'hidden'" class="transition-opacity duration-300 min-w-0">
                <div class="text-sm font-semibold text-white truncate">{{ $user->name ?? 'User' }}</div>
                <div class="text-xs text-slate-400 truncate">{{ $user->email ?? '' }}</div>
            </div>
        </div>
        <!-- Toggle Button -->
        <button @click="sidebarOpen = !sidebarOpen; localStorage.setItem('sidebarOpen', sidebarOpen);" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg hover:bg-slate-800 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500" :title="sidebarOpen ? 'Collapse sidebar' : 'Expand sidebar'">
            <svg :class="sidebarOpen ? 'block' : 'hidden'" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <svg :class="!sidebarOpen ? 'block' : 'hidden'" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span :class="sidebarOpen ? 'block' : 'hidden'" class="text-sm font-medium text-slate-300 transition-opacity duration-300">{{ __('messages.collapse') }}</span>
        </button>
    </div>

</aside>

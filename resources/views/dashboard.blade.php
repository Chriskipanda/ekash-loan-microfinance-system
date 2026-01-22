<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold bg-gradient-to-r from-primary-600 via-accent-600 to-primary-700 bg-clip-text text-transparent">
                    Welcome back, {{ auth()->user()->name }}!
                </h1>
                <p class="text-secondary-500 mt-2 text-lg">{{ __('messages.system_performance') }}</p>
            </div>
            <div class="hidden md:flex items-center gap-2 text-secondary-500">
                <i data-feather="clock" class="w-5 h-5"></i>
                <span class="text-sm font-medium" id="current-time">--:--</span>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- Premium Period Filter Bar -->
        <div class="relative bg-gradient-to-r from-primary-600/95 via-accent-600/95 to-primary-700/95 backdrop-blur-xl rounded-2xl p-6 shadow-xl border border-white/20 overflow-hidden">
            <!-- Animated background elements -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
            </div>
            
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-white font-semibold text-lg flex items-center gap-2">
                        <i data-feather="filter" class="w-5 h-5"></i>
                        {{ __('messages.filter_by_period') }}
                    </h3>
                    <span class="text-white/70 text-sm font-medium">Period: <span class="capitalize font-bold">{{ __('messages.' . $period) }}</span></span>
                </div>
                
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('dashboard', ['period' => 'daily']) }}" 
                       class="group px-5 py-2.5 rounded-lg font-semibold text-sm transition-all duration-300 flex items-center gap-2 {{ $period === 'daily' ? 'bg-white text-primary-600 shadow-lg scale-105' : 'bg-white/15 text-white hover:bg-white/25 backdrop-blur-md border border-white/20' }}">
                        <i data-feather="calendar" class="w-4 h-4"></i>
                        {{ __('messages.daily') }}
                    </a>
                    <a href="{{ route('dashboard', ['period' => 'weekly']) }}" 
                       class="group px-5 py-2.5 rounded-lg font-semibold text-sm transition-all duration-300 flex items-center gap-2 {{ $period === 'weekly' ? 'bg-white text-primary-600 shadow-lg scale-105' : 'bg-white/15 text-white hover:bg-white/25 backdrop-blur-md border border-white/20' }}">
                        <i data-feather="calendar" class="w-4 h-4"></i>
                        {{ __('messages.weekly') }}
                    </a>
                    <a href="{{ route('dashboard', ['period' => 'monthly']) }}" 
                       class="group px-5 py-2.5 rounded-lg font-semibold text-sm transition-all duration-300 flex items-center gap-2 {{ $period === 'monthly' ? 'bg-white text-primary-600 shadow-lg scale-105' : 'bg-white/15 text-white hover:bg-white/25 backdrop-blur-md border border-white/20' }}">
                        <i data-feather="calendar" class="w-4 h-4"></i>
                        {{ __('messages.monthly') }}
                    </a>
                    <a href="{{ route('dashboard', ['period' => 'all']) }}" 
                       class="group px-5 py-2.5 rounded-lg font-semibold text-sm transition-all duration-300 flex items-center gap-2 {{ $period === 'all' ? 'bg-white text-primary-600 shadow-lg scale-105' : 'bg-white/15 text-white hover:bg-white/25 backdrop-blur-md border border-white/20' }}">
                        <i data-feather="bar-chart" class="w-4 h-4"></i>
                        {{ __('messages.all_time') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Premium KPI Statistics Grid -->
        <div class="grid grid-cols-6 gap-3">
            <!-- Total Members Card -->
            <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-br from-primary-600 via-primary-500 to-accent-600 opacity-100"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
                <div class="relative z-10 p-4 h-full flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-white/90 font-semibold text-xs uppercase tracking-wide">{{ __('messages.total_members') }}</h3>
                            <div class="bg-white/20 backdrop-blur-md p-2 rounded-lg">
                                <i data-feather="users" class="w-4 h-4 text-white"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <p class="text-2xl font-black text-white">{{ $totalMembers ?? 0 }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-white/70 text-xs">{{ __('messages.vs_previous_period') }}</span>
                        <div class="flex items-center gap-1 bg-white/20 backdrop-blur-md px-2 py-0.5 rounded-full">
                            <i data-feather="trending-up" class="w-3 h-3 {{ $memberGrowth >= 0 ? 'text-success-300' : 'text-warning-300' }}"></i>
                            <span class="font-bold text-white text-sm">{{ number_format($memberGrowth, 1) }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Loans Card -->
            <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-br from-accent-600 via-accent-500 to-primary-600 opacity-100"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
                <div class="relative z-10 p-4 h-full flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-white/90 font-semibold text-xs uppercase tracking-wide">{{ __('messages.active_loans') }}</h3>
                            <div class="bg-white/20 backdrop-blur-md p-2 rounded-lg">
                                <i data-feather="briefcase" class="w-4 h-4 text-white"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <p class="text-2xl font-black text-white">{{ $activeLoans ?? 0 }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-white/70 text-xs">{{ __('messages.vs_previous_period') }}</span>
                        <div class="flex items-center gap-1 bg-white/20 backdrop-blur-md px-2 py-0.5 rounded-full">
                            <i data-feather="trending-up" class="w-3 h-3 {{ $activeLoansGrowth >= 0 ? 'text-success-300' : 'text-warning-300' }}"></i>
                            <span class="font-bold text-white text-sm">{{ number_format($activeLoansGrowth, 1) }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Disbursement Card -->
            <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 via-indigo-500 to-blue-600 opacity-100"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
                <div class="relative z-10 p-4 h-full flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-white/90 font-semibold text-xs uppercase tracking-wide">{{ __('messages.total_disbursement') }}</h3>
                            <div class="bg-white/20 backdrop-blur-md p-2 rounded-lg">
                                <i data-feather="send" class="w-4 h-4 text-white"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <p class="text-xl font-black text-white">TZS {{ number_format($totalDisbursed ?? 0, 0) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-white/70 text-xs">{{ __('messages.vs_previous_period') }}</span>
                        <div class="flex items-center gap-1 bg-white/20 backdrop-blur-md px-2 py-0.5 rounded-full">
                            <i data-feather="trending-up" class="w-3 h-3 text-success-300"></i>
                            <span class="font-bold text-white text-sm">--</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-br from-success-600 via-success-500 to-emerald-600 opacity-100"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
                <div class="relative z-10 p-8 h-full flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-white/90 font-semibold text-xs uppercase tracking-wide">{{ __('messages.total_repaid') }}</h3>
                            <div class="bg-white/20 backdrop-blur-md p-2 rounded-lg">
                                <i data-feather="check-circle" class="w-4 h-4 text-white"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <p class="text-xl font-black text-white">TZS {{ number_format($totalRepaid ?? 0, 0) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-white/70 text-xs">{{ __('messages.vs_previous_period') }}</span>
                        <div class="flex items-center gap-1 bg-white/20 backdrop-blur-md px-2 py-0.5 rounded-full">
                            <i data-feather="trending-up" class="w-3 h-3 {{ $repaidGrowth >= 0 ? 'text-success-300' : 'text-warning-300' }}"></i>
                            <span class="font-bold text-white text-sm">{{ number_format($repaidGrowth, 1) }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Outstanding Balance Card -->
            <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-br from-warning-600 via-warning-500 to-orange-600 opacity-100"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
                <div class="relative z-10 p-4 h-full flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-white/90 font-semibold text-xs uppercase tracking-wide">{{ __('messages.outstanding') }}</h3>
                            <div class="bg-white/20 backdrop-blur-md p-2 rounded-lg">
                                <i data-feather="alert-circle" class="w-4 h-4 text-white"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <p class="text-xl font-black text-white">TZS {{ number_format($outstanding ?? 0, 0) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-white/70 text-xs">{{ __('messages.remaining_balance') }}</span>
                        <div class="text-white/70 text-xs font-medium">{{ $activeLoans ?? 0 }} {{ __('messages.loans') }}</div>
                    </div>
                </div>
            </div>

            <!-- Total Interest Income Card -->
            <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-600 via-cyan-500 to-teal-600 opacity-100"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
                <div class="relative z-10 p-4 h-full flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-white/90 font-semibold text-xs uppercase tracking-wide">{{ __('messages.total_interest_income') }}</h3>
                            <div class="bg-white/20 backdrop-blur-md p-2 rounded-lg">
                                <i data-feather="percent" class="w-4 h-4 text-white"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <p class="text-xl font-black text-white">TZS {{ number_format($totalInterest ?? 0, 0) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-white/70 text-xs">{{ __('messages.vs_previous_period') }}</span>
                        <div class="flex items-center gap-1 bg-white/20 backdrop-blur-md px-2 py-0.5 rounded-full">
                            <i data-feather="trending-up" class="w-3 h-3 text-success-300"></i>
                            <span class="font-bold text-white text-sm">--</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Section Header -->
        <div class="pt-8">
            <h2 class="text-3xl font-bold text-secondary-900 flex items-center gap-3">
                <div class="w-1 h-10 bg-gradient-to-b from-primary-600 to-accent-600 rounded-full"></div>
                {{ __('messages.system_analytics') }}
            </h2>
        </div>

        <!-- Charts Grid -->
        <div class="space-y-8">
            <!-- Growth Overview Card -->
            <div class="relative rounded-2xl overflow-hidden shadow-lg border border-secondary-200/50 hover:shadow-xl transition-shadow duration-300 bg-white p-8">
                <div class="absolute top-0 right-0 w-48 h-48 bg-gradient-to-bl from-primary-100 to-transparent rounded-full -mr-24 -mt-24 opacity-50"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-2xl font-bold text-secondary-900">{{ __('messages.growth_overview') }}</h3>
                            <p class="text-secondary-500 text-sm mt-1">{{ __('messages.system_performance_metrics') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-4xl font-black text-primary-600">{{ $totalMembers ?? 0 }}</p>
                            <p class="text-secondary-500 text-sm">{{ __('messages.active_members') }}</p>
                        </div>
                    </div>
                    <div class="relative h-72">
                        <canvas id="growthOverviewChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Charts Row 1 -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Repayment Trends -->
                <div class="relative rounded-2xl overflow-hidden shadow-lg border border-secondary-200/50 hover:shadow-xl transition-shadow duration-300 bg-white p-8">
                    <div class="absolute top-0 left-0 w-48 h-48 bg-gradient-to-br from-info-100 to-transparent rounded-full -ml-24 -mt-24 opacity-50"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-secondary-900">{{ __('messages.repayment_trends') }}</h3>
                            <div class="bg-info-100 text-info-700 px-3 py-1 rounded-full text-xs font-semibold">
                                {{ $period === 'all' ? __('messages.all_time') : ucfirst(__('messages.' . $period)) }}
                            </div>
                        </div>
                        <div class="relative h-64">
                            <canvas id="repaymentTrendsChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Member Growth -->
                <div class="relative rounded-2xl overflow-hidden shadow-lg border border-secondary-200/50 hover:shadow-xl transition-shadow duration-300 bg-white p-8">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-gradient-to-bl from-success-100 to-transparent rounded-full -mr-24 -mt-24 opacity-50"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-secondary-900">{{ __('messages.member_acquisition') }}</h3>
                            <div class="bg-success-100 text-success-700 px-3 py-1 rounded-full text-xs font-semibold">
                                {{ $period === 'all' ? __('messages.all_time') : ucfirst(__('messages.' . $period)) }}
                            </div>
                        </div>
                        <div class="relative h-64">
                            <canvas id="memberGrowthChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row 2 -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Loan Default Rate -->
                <div class="relative rounded-2xl overflow-hidden shadow-lg border border-secondary-200/50 hover:shadow-xl transition-shadow duration-300 bg-white p-8">
                    <div class="absolute top-0 left-0 w-48 h-48 bg-gradient-to-br from-warning-100 to-transparent rounded-full -ml-24 -mt-24 opacity-50"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-secondary-900">{{ __('messages.loan_status_distribution') }}</h3>
                            <div class="text-right">
                                <p class="text-sm text-secondary-500">Total Loans</p>
                                <p class="text-2xl font-black text-primary-600">{{ ($activeLoans ?? 0) + ($completedLoans ?? 0) + ($defaultedLoans ?? 0) }}</p>
                            </div>
                        </div>
                        <div class="relative h-64 flex items-center justify-center">
                            <canvas id="defaultRateChart" style="max-width: 300px;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Top Performing Workstations -->
                <div class="relative rounded-2xl overflow-hidden shadow-lg border border-secondary-200/50 hover:shadow-xl transition-shadow duration-300 bg-white p-8">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-gradient-to-bl from-accent-100 to-transparent rounded-full -mr-24 -mt-24 opacity-50"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-secondary-900">{{ __('messages.top_workstations') }}</h3>
                            <div class="text-right">
                                <p class="text-sm text-secondary-500">Performance</p>
                                <p class="text-2xl font-black text-accent-600">Top 5</p>
                            </div>
                        </div>
                        <div class="relative h-64">
                            <canvas id="topWorkstationsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Repayment vs Disbursement Comparison -->
            <div class="relative rounded-2xl overflow-hidden shadow-lg border border-secondary-200/50 hover:shadow-xl transition-shadow duration-300 bg-white p-8">
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-bl from-primary-100 to-transparent rounded-full -mr-32 -mt-32 opacity-50"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-2xl font-bold text-secondary-900">{{ __('messages.performance_comparison') }}</h3>
                            <p class="text-secondary-500 text-sm mt-1">{{ __('messages.members_vs_repayments') }}</p>
                        </div>
                        <div class="flex gap-4">
                            <div class="text-right">
                                <p class="text-sm text-secondary-500">{{ __('messages.members_added') }}</p>
                                <p class="text-2xl font-black text-primary-600">{{ $totalMembers ?? 0 }}</p>
                            </div>
                            <div class="w-px bg-secondary-200"></div>
                            <div class="text-right">
                                <p class="text-sm text-secondary-500">{{ __('messages.recent_repayments') }}</p>
                                <p class="text-2xl font-black text-success-600">{{ number_format($totalRepaid ?? 0, 0) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="relative h-72">
                        <canvas id="repayVsDisburseChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Section Header -->
        <div class="pt-12">
            <h2 class="text-3xl font-bold text-secondary-900 flex items-center gap-3">
                <div class="w-1 h-10 bg-gradient-to-b from-success-600 to-emerald-600 rounded-full"></div>
                Recent Activity
            </h2>
        </div>

        <!-- Recent Activity Grid -->
        <div class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Loans -->
                <div class="relative rounded-2xl overflow-hidden shadow-lg border border-secondary-200/50 hover:shadow-xl transition-shadow duration-300 bg-white p-8">
                    <div class="absolute top-0 left-0 w-48 h-48 bg-gradient-to-br from-accent-100 to-transparent rounded-full -ml-24 -mt-24 opacity-50"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-secondary-900">{{ __('messages.recent_disbursements') }}</h3>
                            <a href="{{ route('loans.index') }}" class="text-primary-600 hover:text-primary-700 font-semibold text-sm flex items-center gap-1">
                                View All
                                <i data-feather="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                        <div class="space-y-3">
                            @forelse($recentLoans ?? [] as $loan)
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-secondary-50 to-transparent rounded-xl hover:from-secondary-100 transition-colors border border-secondary-200/50 group cursor-pointer">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-accent-500 to-primary-600 rounded-xl flex items-center justify-center">
                                        <i data-feather="briefcase" class="w-6 h-6 text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-secondary-900 group-hover:text-primary-600 transition-colors">{{ $loan->member->full_name ?? 'N/A' }}</p>
                                        <p class="text-sm text-secondary-500">TZS {{ number_format($loan->principal ?? 0, 0) }} loan</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-secondary-900">{{ ucfirst($loan->status ?? 'active') }}</p>
                                    <p class="text-xs text-secondary-500">{{ is_string($loan->start_date) ? \Carbon\Carbon::parse($loan->start_date)->format('M d') : $loan->start_date?->format('M d') }}</p>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-12">
                                <i data-feather="inbox" class="w-12 h-12 text-secondary-300 mx-auto mb-3"></i>
                                <p class="text-secondary-500 font-medium">{{ __('messages.no_recent_loans') }}</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Recent Repayments -->
                <div class="relative rounded-2xl overflow-hidden shadow-lg border border-secondary-200/50 hover:shadow-xl transition-shadow duration-300 bg-white p-8">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-gradient-to-bl from-success-100 to-transparent rounded-full -mr-24 -mt-24 opacity-50"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-secondary-900">{{ __('messages.recent_repayments') }}</h3>
                            <a href="{{ route('loans.index') }}" class="text-success-600 hover:text-success-700 font-semibold text-sm flex items-center gap-1">
                                View All
                                <i data-feather="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                        <div class="space-y-3">
                            @forelse($recentRepayments ?? [] as $repayment)
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-secondary-50 to-transparent rounded-xl hover:from-secondary-100 transition-colors border border-secondary-200/50 group cursor-pointer">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-success-500 to-emerald-600 rounded-xl flex items-center justify-center">
                                        <i data-feather="check-circle" class="w-6 h-6 text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-secondary-900 group-hover:text-success-600 transition-colors">{{ $repayment->loan->member->full_name ?? 'N/A' }}</p>
                                        <p class="text-sm text-secondary-500">TZS {{ number_format($repayment->amount ?? 0, 0) }} paid</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="inline-flex items-center gap-1 bg-success-100 text-success-700 px-2 py-1 rounded-full text-xs font-semibold">
                                        <i data-feather="check" class="w-3 h-3"></i>
                                        Completed
                                    </div>
                                    <p class="text-xs text-secondary-500 mt-1">{{ is_string($repayment->payment_date) ? \Carbon\Carbon::parse($repayment->payment_date)->format('M d') : $repayment->payment_date?->format('M d') }}</p>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-12">
                                <i data-feather="inbox" class="w-12 h-12 text-secondary-300 mx-auto mb-3"></i>
                                <p class="text-secondary-500 font-medium">{{ __('messages.no_recent_loans') }}</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Section Header -->
        <div class="pt-12">
            <h2 class="text-3xl font-bold text-secondary-900 flex items-center gap-3">
                <div class="w-1 h-10 bg-gradient-to-b from-warning-600 to-orange-600 rounded-full"></div>
                Quick Actions
            </h2>
        </div>

        <!-- Quick Actions Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Add Member -->
            <a href="{{ route('members.create') }}" class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105 h-48">
                <div class="absolute inset-0 bg-gradient-to-br from-primary-600 via-primary-500 to-accent-600 opacity-100"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute inset-0 bg-gradient-to-bl from-transparent via-transparent to-white/10"></div>
                <div class="relative z-10 h-full flex flex-col items-center justify-center text-center gap-4 p-6">
                    <div class="bg-white/20 backdrop-blur-md p-4 rounded-2xl group-hover:scale-110 transition-transform">
                        <i data-feather="user-plus" class="w-8 h-8 text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-lg">Add Member</h3>
                        <p class="text-white/70 text-sm mt-1">Register new member</p>
                    </div>
                </div>
            </a>

            <!-- Disburse Loan -->
            <a href="{{ route('loans.create') }}" class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105 h-48">
                <div class="absolute inset-0 bg-gradient-to-br from-accent-600 via-accent-500 to-primary-600 opacity-100"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute inset-0 bg-gradient-to-bl from-transparent via-transparent to-white/10"></div>
                <div class="relative z-10 h-full flex flex-col items-center justify-center text-center gap-4 p-6">
                    <div class="bg-white/20 backdrop-blur-md p-4 rounded-2xl group-hover:scale-110 transition-transform">
                        <i data-feather="plus-circle" class="w-8 h-8 text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-lg">Disburse Loan</h3>
                        <p class="text-white/70 text-sm mt-1">Create new loan</p>
                    </div>
                </div>
            </a>

            <!-- View Reports -->
            <a href="{{ route('reports.index') }}" class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105 h-48">
                <div class="absolute inset-0 bg-gradient-to-br from-success-600 via-success-500 to-emerald-600 opacity-100"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute inset-0 bg-gradient-to-bl from-transparent via-transparent to-white/10"></div>
                <div class="relative z-10 h-full flex flex-col items-center justify-center text-center gap-4 p-6">
                    <div class="bg-white/20 backdrop-blur-md p-4 rounded-2xl group-hover:scale-110 transition-transform">
                        <i data-feather="bar-chart-2" class="w-8 h-8 text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-lg">View Reports</h3>
                        <p class="text-white/70 text-sm mt-1">Detailed analytics</p>
                    </div>
                </div>
            </a>

            <!-- View Members -->
            <a href="{{ route('members.index') }}" class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105 h-48">
                <div class="absolute inset-0 bg-gradient-to-br from-info-600 via-info-500 to-cyan-600 opacity-100"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute inset-0 bg-gradient-to-bl from-transparent via-transparent to-white/10"></div>
                <div class="relative z-10 h-full flex flex-col items-center justify-center text-center gap-4 p-6">
                    <div class="bg-white/20 backdrop-blur-md p-4 rounded-2xl group-hover:scale-110 transition-transform">
                        <i data-feather="users" class="w-8 h-8 text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-lg">View Members</h3>
                        <p class="text-white/70 text-sm mt-1">All members list</p>
                    </div>
                </div>
            </a>
        </div>
    @push('scripts')
    <script>
        // Live clock
        function updateClock() {
            const timeEl = document.getElementById('current-time');
            if (timeEl) {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                timeEl.textContent = `${hours}:${minutes}`;
            }
        }
        
        updateClock();
        setInterval(updateClock, 60000);
        
        function dashboardFilter(currentPeriod) {
            return {
                selected: currentPeriod || 'realtime',
                filterOptions: [
                    { value: 'realtime', label: 'Realtime', icon: 'zap', activeClass: 'bg-gradient-to-r from-info-400 to-accent-400 text-white', inactiveClass: 'bg-white text-info-700 hover:bg-info-50' },
                    { value: 'day', label: 'Day', icon: 'sun', activeClass: 'bg-gradient-to-r from-primary-400 to-primary-600 text-white', inactiveClass: 'bg-white text-primary-700 hover:bg-primary-50' },
                    { value: 'week', label: 'Week', icon: 'calendar', activeClass: 'bg-gradient-to-r from-success-400 to-success-600 text-white', inactiveClass: 'bg-white text-success-700 hover:bg-success-50' },
                    { value: 'month', label: 'Month', icon: 'calendar', activeClass: 'bg-gradient-to-r from-warning-400 to-warning-600 text-white', inactiveClass: 'bg-white text-warning-700 hover:bg-warning-50' },
                    { value: 'all', label: 'All Time', icon: 'bar-chart-2', activeClass: 'bg-gradient-to-r from-secondary-400 to-secondary-700 text-white', inactiveClass: 'bg-white text-secondary-700 hover:bg-secondary-50' },
                ],
                selectFilter(val) {
                    this.selected = val;
                    this.updateDashboard(val);
                },
                updateDashboard(val) {
                    // Show loading state
                    document.body.style.cursor = 'wait';
                    
                    // Navigate to dashboard with the selected period as query parameter
                    const url = new URL(window.location.href);
                    url.searchParams.set('period', val);
                    
                    // Simulate a brief loading delay for visual feedback
                    setTimeout(() => {
                        window.location.href = url.toString();
                    }, 300);
                }
            }
        }
        
        // Chart.js gradient helpers
        const chartGradients = {
            primary: (ctx) => {
                const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(109, 40, 217, 0.3)');
                gradient.addColorStop(1, 'rgba(109, 40, 217, 0.01)');
                return gradient;
            },
            success: (ctx) => {
                const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(34, 197, 94, 0.3)');
                gradient.addColorStop(1, 'rgba(34, 197, 94, 0.01)');
                return gradient;
            },
            info: (ctx) => {
                const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(59, 130, 246, 0.3)');
                gradient.addColorStop(1, 'rgba(59, 130, 246, 0.01)');
                return gradient;
            }
        };
        
        // Cash Flow Chart
        const cashFlowCtx = document.getElementById('cashFlowChart')?.getContext('2d');
        if (cashFlowCtx) {
            new Chart(cashFlowCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Disbursed',
                        data: [30000, 45000, 38000, 52000, 61000, 48000],
                        borderColor: '#6d28d9',
                        backgroundColor: 'rgba(109, 40, 217, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }, {
                        label: 'Repaid',
                        data: [25000, 30000, 32000, 35000, 42000, 38000],
                        borderColor: '#22c55e',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₦' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }

        // Loan Status Chart
        const loanStatusCtx = document.getElementById('loanStatusChart')?.getContext('2d');
        if (loanStatusCtx) {
            new Chart(loanStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Active', 'Completed', 'Defaulted'],
                    datasets: [{
                        data: [{{ $activeLoans }}, {{ $completedLoans }}, {{ $defaultedLoans }}],
                        backgroundColor: [
                            '#6d28d9',
                            '#22c55e',
                            '#ef4444'
                        ],
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Growth Overview Chart
        const growthOverviewCtx = document.getElementById('growthOverviewChart')?.getContext('2d');
        if (growthOverviewCtx) {
            const monthlyGrowthLabels = {!! json_encode(array_keys($monthlyGrowth)) !!};
            const monthlyGrowthData = {!! json_encode(array_values($monthlyGrowth)) !!};
            
            new Chart(growthOverviewCtx, {
                type: 'line',
                data: {
                    labels: monthlyGrowthLabels.length > 0 ? monthlyGrowthLabels : ['No data'],
                    datasets: [{
                        label: 'New Members',
                        data: monthlyGrowthData.length > 0 ? monthlyGrowthData : [0],
                        borderColor: '#22c55e',
                        backgroundColor: chartGradients.success(growthOverviewCtx),
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#22c55e',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // Repayment Trends Chart
        const repaymentTrendsCtx = document.getElementById('repaymentTrendsChart')?.getContext('2d');
        if (repaymentTrendsCtx) {
            const repaymentLabels = {!! json_encode(array_keys($repaymentTrends)) !!};
            const repaymentData = {!! json_encode(array_values($repaymentTrends)) !!};
            
            new Chart(repaymentTrendsCtx, {
                type: 'line',
                data: {
                    labels: repaymentLabels.length > 0 ? repaymentLabels : ['No data'],
                    datasets: [{
                        label: 'Repayments',
                        data: repaymentData.length > 0 ? repaymentData : [0],
                        borderColor: '#3b82f6',
                        backgroundColor: chartGradients.info(repaymentTrendsCtx),
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'top' } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        // Member Growth Chart
        const memberGrowthCtx = document.getElementById('memberGrowthChart')?.getContext('2d');
        if (memberGrowthCtx) {
            const memberLabels = {!! json_encode(array_keys($monthlyGrowth)) !!};
            const memberData = {!! json_encode(array_values($monthlyGrowth)) !!};
            
            new Chart(memberGrowthCtx, {
                type: 'line',
                data: {
                    labels: memberLabels.length > 0 ? memberLabels : ['No data'],
                    datasets: [{
                        label: 'New Members',
                        data: memberData.length > 0 ? memberData : [0],
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: '#f59e0b',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'top' } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        // Default Rate Chart
        const defaultRateCtx = document.getElementById('defaultRateChart')?.getContext('2d');
        if (defaultRateCtx) {
            new Chart(defaultRateCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Active', 'Completed', 'Defaulted'],
                    datasets: [{
                        data: [{{ $activeLoans ?? 0 }}, {{ $completedLoans ?? 0 }}, {{ $defaultedLoans ?? 0 }}],
                        backgroundColor: ['#6d28d9', '#22c55e', '#ef4444'],
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { position: 'bottom' }
                    }
                }
            });
        }

        // Top Workstations Chart
        const topWorkstationsCtx = document.getElementById('topWorkstationsChart')?.getContext('2d');
        if (topWorkstationsCtx) {
            const wsLabels = {!! json_encode($workstationLabels ?? []) !!};
            const wsData = {!! json_encode($workstationData ?? []) !!};
            
            new Chart(topWorkstationsCtx, {
                type: 'bar',
                data: {
                    labels: wsLabels.length > 0 ? wsLabels : ['No data'],
                    datasets: [{
                        label: 'Disbursed',
                        data: wsData.length > 0 ? wsData : [0],
                        backgroundColor: [
                            '#7c3aed', '#06b6d4', '#22c55e', '#f59e0b', '#ef4444'
                        ],
                        borderRadius: 8,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        // Repayment vs Disbursement Chart
        const repayVsDisburseCtx = document.getElementById('repayVsDisburseChart')?.getContext('2d');
        if (repayVsDisburseCtx) {
            const disLabels = {!! json_encode(array_keys($monthlyGrowth ?? [])) !!};
            const disData = {!! json_encode(array_values($monthlyGrowth ?? [])) !!};
            const repayData = {!! json_encode(array_values($repaymentTrends ?? [])) !!};
            
            new Chart(repayVsDisburseCtx, {
                type: 'bar',
                data: {
                    labels: disLabels.length > 0 ? disLabels : ['No data'],
                    datasets: [
                        {
                            label: 'Members Added',
                            data: disData.length > 0 ? disData : [0],
                            backgroundColor: '#6d28d9',
                            borderRadius: 8,
                            borderSkipped: false
                        },
                        {
                            label: 'Repayments',
                            data: repayData.length > 0 ? repayData : [0],
                            backgroundColor: '#22c55e',
                            borderRadius: 8,
                            borderSkipped: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'top' } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
        
        document.addEventListener('alpine:init', () => {
            Alpine.data('dashboardFilter', dashboardFilter);
        });
        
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
        
        // Add smooth scroll animation for stat cards
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        document.querySelectorAll('[class*="rounded-2xl"]').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
            observer.observe(el);
        });
    </script>
    @endpush
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900">Loans Management Dashboard</h1>
            <p class="text-secondary-500 mt-1">Comprehensive loan portfolio analytics with real-time tracking</p>
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-button href="{{ route('loans.create') }}" variant="primary">
            <i data-feather="plus" class="w-4 h-4"></i>
            Disburse Loan
        </x-button>
    </x-slot>

    <div x-data="loansManager()" class="space-y-6">
        <!-- Key Performance Indicators -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card 
                title="Total Loans" 
                value="{{ $totalLoans ?? 0 }}" 
                subtitle="Active & Completed"
                color="primary"
                icon="trending-up"
            />
            <x-stat-card 
                title="Total Disbursed" 
                value="{{ number_format($totalAmount ?? 0, 0) }}" 
                subtitle="All time"
                color="accent"
                icon="dollar-sign"
            />
            <x-stat-card 
                title="Amount Repaid" 
                value="{{ number_format($totalRepaid ?? 0, 0) }}" 
                subtitle="Received"
                color="success"
                icon="check-circle"
            />
            <x-stat-card 
                title="Outstanding" 
                value="{{ number_format($outstanding ?? 0, 0) }}" 
                subtitle="Due"
                color="warning"
                icon="alert-circle"
            />
        </div>

        <!-- Status Distribution Chart -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <x-card title="Loan Status Distribution" bordered class="lg:col-span-2">
                <canvas id="loanStatusChart" height="80"></canvas>
            </x-card>

            <x-card title="Portfolio Health" bordered>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-medium text-secondary-700">Active Loans</span>
                            <span class="text-xl font-bold text-accent-600">{{ $activeLoans ?? 0 }}</span>
                        </div>
                        <div class="w-full bg-secondary-200 rounded-full h-2">
                            <div class="bg-accent-500 h-2 rounded-full" style="width: {{ $activeLoans > 0 ? min(($activeLoans / max($totalLoans, 1)) * 100, 100) : 0 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-medium text-secondary-700">Completed</span>
                            <span class="text-xl font-bold text-success-600">{{ $completedLoans ?? 0 }}</span>
                        </div>
                        <div class="w-full bg-secondary-200 rounded-full h-2">
                            <div class="bg-success-500 h-2 rounded-full" style="width: {{ $completedLoans > 0 ? min(($completedLoans / max($totalLoans, 1)) * 100, 100) : 0 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-medium text-secondary-700">Defaulted</span>
                            <span class="text-xl font-bold text-danger-600">{{ $defaultedLoans ?? 0 }}</span>
                        </div>
                        <div class="w-full bg-secondary-200 rounded-full h-2">
                            <div class="bg-danger-500 h-2 rounded-full" style="width: {{ $defaultedLoans > 0 ? min(($defaultedLoans / max($totalLoans, 1)) * 100, 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Advanced Filtering & Search -->
        <x-card title="Filters & Search" bordered>
            <form method="GET" action="{{ route('loans.index') }}" class="space-y-4" @submit="handleFilterSubmit">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Search Input -->
                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                            <i data-feather="search" class="w-4 h-4 inline mr-1"></i>
                            Search Member
                        </label>
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Name, phone..." 
                            value="{{ request('search') }}"
                            @input="debounceSearch($event)"
                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                        />
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                            <i data-feather="filter" class="w-4 h-4 inline mr-1"></i>
                            Status
                        </label>
                        <select name="status" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="defaulted" {{ request('status') === 'defaulted' ? 'selected' : '' }}>Defaulted</option>
                        </select>
                    </div>

                    <!-- Min Amount -->
                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                            <i data-feather="trending-up" class="w-4 h-4 inline mr-1"></i>
                            Min Amount
                        </label>
                        <input 
                            type="number" 
                            name="min_amount" 
                            placeholder="0" 
                            value="{{ request('min_amount') }}"
                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                        />
                    </div>

                    <!-- Max Amount -->
                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                            <i data-feather="trending-down" class="w-4 h-4 inline mr-1"></i>
                            Max Amount
                        </label>
                        <input 
                            type="number" 
                            name="max_amount" 
                            placeholder="999999" 
                            value="{{ request('max_amount') }}"
                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                        />
                    </div>

                    <!-- Sort By -->
                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                            <i data-feather="sort-desc" class="w-4 h-4 inline mr-1"></i>
                            Sort By
                        </label>
                        <select name="sort" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                            <option value="highest" {{ request('sort') === 'highest' ? 'selected' : '' }}>Highest Amount</option>
                            <option value="lowest" {{ request('sort') === 'lowest' ? 'selected' : '' }}>Lowest Amount</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <x-button type="submit" variant="primary">
                        <i data-feather="search" class="w-4 h-4"></i>
                        Apply Filters
                    </x-button>
                    <a href="{{ route('loans.index') }}" class="px-4 py-2 text-secondary-700 border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
                        <i data-feather="x" class="w-4 h-4 inline mr-1"></i>
                        Reset
                    </a>
                </div>
            </form>
        </x-card>

        <!-- Loans Table with Real-time Updates -->
        <x-card title="All Loans" bordered>
            <div class="space-y-4">
                <!-- Table Controls -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="text-sm text-secondary-600">
                        Showing <span class="font-semibold">{{ $loans->count() }}</span> of <span class="font-semibold">{{ $totalLoans ?? 0 }}</span> loans
                    </div>
                    <div class="flex gap-2">
                        <button @click="toggleViewMode" class="p-2 text-secondary-600 hover:text-primary-600 transition-colors rounded-lg border border-secondary-300 hover:border-primary-300">
                            <i data-feather="list" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- Responsive Table -->
                <div>
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-secondary-200 bg-secondary-50">
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Member</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Principal</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase hidden md:table-cell">Interest</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase hidden lg:table-cell">Repaid</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase hidden lg:table-cell">Balance</th>
                                <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Status</th>
                                <th class="px-4 sm:px-6 py-3 text-right text-xs font-semibold text-secondary-700 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($loans ?? [] as $loan)
                            <tr class="border-b border-secondary-200 hover:bg-secondary-50 transition-colors">
                                <td class="px-4 sm:px-6 py-4">
                                    <p class="font-medium text-secondary-900 truncate">{{ $loan->member->full_name ?? 'N/A' }}</p>
                                </td>
                                <td class="px-4 sm:px-6 py-4 font-semibold text-secondary-900">{{ number_format($loan->principal, 0) }}</td>
                                <td class="px-4 sm:px-6 py-4 text-secondary-700 hidden md:table-cell">{{ $loan->interest_rate ?? 0 }}%</td>
                                <td class="px-4 sm:px-6 py-4 font-medium text-success-600 hidden lg:table-cell">{{ number_format($loan->repayments_sum_amount ?? 0, 0) }}</td>
                                <td class="px-4 sm:px-6 py-4 font-bold hidden lg:table-cell">
                                    @php
                                        $balance = ($loan->principal + (($loan->principal * $loan->interest_rate) / 100)) - ($loan->repayments_sum_amount ?? 0);
                                    @endphp
                                    <span class="{{ $balance > 0 ? 'text-danger-600' : 'text-success-600' }}">
                                        {{ number_format(max(0, $balance), 0) }}
                                    </span>
                                </td>
                                <td class="px-4 sm:px-6 py-4">
                                    @if($loan->status === 'active')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent-100 text-accent-800">Active</span>
                                    @elseif($loan->status === 'completed')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-success-100 text-success-800">Completed</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-danger-100 text-danger-800">{{ ucfirst($loan->status) }}</span>
                                    @endif
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('repayments.member', $loan->member_id) }}" class="p-2 text-primary-600 hover:bg-primary-100 rounded-lg transition-colors" title="View Repayments">
                                            <i data-feather="credit-card" class="w-4 h-4"></i>
                                        </a>
                                        <a href="{{ route('loans.edit', $loan) }}" class="p-2 text-accent-600 hover:bg-accent-100 rounded-lg transition-colors" title="Edit">
                                            <i data-feather="edit-2" class="w-4 h-4"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <i data-feather="inbox" class="w-12 h-12 text-secondary-300"></i>
                                        <p class="text-secondary-500 text-lg">No loans found</p>
                                        <a href="{{ route('loans.create') }}" class="text-primary-600 hover:text-primary-700 font-medium">
                                            Create your first loan →
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($loans->hasPages())
                <div class="flex justify-between items-center pt-4 border-t border-secondary-200">
                    <div>
                        {{ $loans->links() }}
                    </div>
                </div>
                @endif
            </div>
        </x-card>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>
        // Loan status distribution chart
        const ctx = document.getElementById('loanStatusChart');
        if(ctx) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Active', 'Completed', 'Defaulted'],
                    datasets: [{
                        data: [{{ $activeLoans ?? 0 }}, {{ $completedLoans ?? 0 }}, {{ $defaultedLoans ?? 0 }}],
                        backgroundColor: ['#06b6d4', '#22c55e', '#ef4444'],
                        borderColor: '#ffffff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                font: { size: 13, weight: 'bold' }
                            }
                        }
                    }
                }
            });
        }

        function loansManager() {
            return {
                debounceSearch(event) {
                    clearTimeout(this.searchTimeout);
                    this.searchTimeout = setTimeout(() => {
                        // Real-time search implementation
                    }, 500);
                },
                handleFilterSubmit(e) {
                    // Handle filter submission
                },
                toggleViewMode() {
                    // Toggle between list and card views
                }
            };
        }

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
    </script>
    @endpush
</x-app-layout>

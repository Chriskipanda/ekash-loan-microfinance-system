<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-secondary-900">Reports & Analytics</h1>
                <p class="text-secondary-500 mt-1">Comprehensive system assessment and reporting dashboard</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Period Filters -->
        <x-card title="Filter by Period" bordered>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('reports.index', ['period' => 'daily']) }}" class="px-4 py-2 rounded-lg font-medium transition-colors {{ $period === 'daily' ? 'bg-primary-600 text-white' : 'bg-secondary-100 text-secondary-700 hover:bg-secondary-200' }}">
                    <i data-feather="calendar" class="w-4 h-4 inline mr-2"></i>Daily
                </a>
                <a href="{{ route('reports.index', ['period' => 'weekly']) }}" class="px-4 py-2 rounded-lg font-medium transition-colors {{ $period === 'weekly' ? 'bg-primary-600 text-white' : 'bg-secondary-100 text-secondary-700 hover:bg-secondary-200' }}">
                    <i data-feather="calendar" class="w-4 h-4 inline mr-2"></i>Weekly
                </a>
                <a href="{{ route('reports.index', ['period' => 'monthly']) }}" class="px-4 py-2 rounded-lg font-medium transition-colors {{ $period === 'monthly' ? 'bg-primary-600 text-white' : 'bg-secondary-100 text-secondary-700 hover:bg-secondary-200' }}">
                    <i data-feather="calendar" class="w-4 h-4 inline mr-2"></i>Monthly
                </a>
                <a href="{{ route('reports.index', ['period' => 'all']) }}" class="px-4 py-2 rounded-lg font-medium transition-colors {{ $period === 'all' ? 'bg-primary-600 text-white' : 'bg-secondary-100 text-secondary-700 hover:bg-secondary-200' }}">
                    <i data-feather="calendar" class="w-4 h-4 inline mr-2"></i>All Time
                </a>
            </div>
        </x-card>

        <!-- Key Performance Indicators -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card 
                title="Total Members" 
                value="{{ $totalMembers ?? 0 }}" 
                subtitle="Growth: {{ number_format($memberGrowth, 1) }}%"
                color="primary"
                icon="users"
            />
            <x-stat-card 
                title="Active Loans" 
                value="{{ $activeLoans ?? 0 }}" 
                subtitle="Growth: {{ number_format($activeLoansGrowth, 1) }}%"
                color="accent"
                icon="trending-up"
            />
            <x-stat-card 
                title="Total Repaid" 
                value="{{ number_format($totalRepaid ?? 0, 0) }}" 
                subtitle="Growth: {{ number_format($repaidGrowth, 1) }}%"
                color="success"
                icon="check-circle"
            />
            <x-stat-card 
                title="Outstanding" 
                value="{{ number_format($outstanding ?? 0, 0) }}" 
                subtitle="Remaining balance"
                color="danger"
                icon="alert-circle"
            />
        </div>

        <!-- Portfolio Overview -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Loan Status Distribution -->
            <x-card title="Loan Status Distribution" bordered>
                <canvas id="loanStatusChart" height="300"></canvas>
            </x-card>

            <!-- Financial Summary -->
            <x-card title="Financial Summary" bordered>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-secondary-200">
                        <span class="text-sm font-medium text-secondary-600">Total Repaid</span>
                        <span class="text-lg font-bold text-success-600">{{ number_format($totalRepaid ?? 0, 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-secondary-200">
                        <span class="text-sm font-medium text-secondary-600">Total Interest</span>
                        <span class="text-lg font-bold text-accent-600">{{ number_format($totalInterest ?? 0, 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-secondary-200">
                        <span class="text-sm font-medium text-secondary-600">Repayment Rate</span>
                        @php
                            $repaymentRate = $totalDisbursed > 0 ? ($totalRepaid / ($totalDisbursed + $totalInterest) * 100) : 0;
                        @endphp
                        <span class="text-lg font-bold text-primary-600">{{ number_format($repaymentRate, 1) }}%</span>
                    </div>
                </div>
            </x-card>

            <!-- Loan Status Metrics -->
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

        <!-- Report Generation Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Loan Disbursal Report -->
            <x-card title="Loan Disbursal Report" bordered class="flex flex-col">
                <p class="text-secondary-600 text-sm mb-4 flex-1">Analyze loan disbursal patterns, amounts, dates, and member details for comprehensive disbursal insights.</p>
                <div class="space-y-2">
                    <a href="{{ route('reports.loan_disbursal') }}" class="block w-full px-4 py-2 bg-accent-600 text-white text-center rounded-lg hover:bg-accent-700 transition-colors text-sm font-medium">
                        <i data-feather="file-text" class="w-4 h-4 inline mr-1"></i>
                        Generate Report
                    </a>
                </div>
            </x-card>

            <!-- Repayment Report -->
            <x-card title="Repayment Report" bordered class="flex flex-col">
                <p class="text-secondary-600 text-sm mb-4 flex-1">Track repayment activities, dates, amounts, and member payment history for performance analysis.</p>
                <div class="space-y-2">
                    <a href="{{ route('reports.repayment') }}" class="block w-full px-4 py-2 bg-success-600 text-white text-center rounded-lg hover:bg-success-700 transition-colors text-sm font-medium">
                        <i data-feather="file-text" class="w-4 h-4 inline mr-1"></i>
                        Generate Report
                    </a>
                </div>
            </x-card>
        </div>

        <!-- Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Loans -->
            <x-card title="Recent Loans Disbursed" bordered>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-secondary-200 bg-secondary-50">
                                <th class="px-4 py-2 text-left text-xs font-semibold text-secondary-700 uppercase">Member</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-secondary-700 uppercase">Amount</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-secondary-700 uppercase">Date</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-secondary-700 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLoans ?? [] as $loan)
                            <tr class="border-b border-secondary-200 hover:bg-secondary-50 transition-colors">
                                <td class="px-4 py-2 font-medium text-secondary-900">{{ $loan->member->full_name ?? 'N/A' }}</td>
                                <td class="px-4 py-2 font-semibold text-secondary-900">{{ number_format($loan->principal, 0) }}</td>
                                <td class="px-4 py-2 text-secondary-600">{{ is_string($loan->start_date) ? \Carbon\Carbon::parse($loan->start_date)->format('M d, Y') : $loan->start_date->format('M d, Y') }}</td>
                                <td class="px-4 py-2">
                                    @if($loan->status === 'active')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-accent-100 text-accent-800">Active</span>
                                    @elseif($loan->status === 'completed')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-success-100 text-success-800">Completed</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-danger-100 text-danger-800">{{ ucfirst($loan->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-secondary-500">No recent loans</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>

            <!-- Recent Repayments -->
            <x-card title="Recent Repayments" bordered>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-secondary-200 bg-secondary-50">
                                <th class="px-4 py-2 text-left text-xs font-semibold text-secondary-700 uppercase">Member</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-secondary-700 uppercase">Amount</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-secondary-700 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentRepayments ?? [] as $repayment)
                            <tr class="border-b border-secondary-200 hover:bg-secondary-50 transition-colors">
                                <td class="px-4 py-2 font-medium text-secondary-900">{{ $repayment->loan->member->full_name ?? 'N/A' }}</td>
                                <td class="px-4 py-2 font-semibold text-success-600">{{ number_format($repayment->amount, 0) }}</td>
                                <td class="px-4 py-2 text-secondary-600">{{ is_string($repayment->payment_date) ? \Carbon\Carbon::parse($repayment->payment_date)->format('M d, Y') : $repayment->payment_date->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-secondary-500">No recent repayments</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>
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
                        }
                    }
                }
            });
        }

        feather.replace();
    </script>
    @endpush
</x-app-layout>

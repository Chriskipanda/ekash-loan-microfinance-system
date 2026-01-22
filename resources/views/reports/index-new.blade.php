<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900">Reports & Analytics</h1>
            <p class="text-secondary-500 mt-1">Comprehensive insights and performance metrics</p>
        </div>
    </x-slot>

    <div class="space-y-8">
        <!-- Report Navigation -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('reports.workstation') }}" class="p-6 bg-gradient-to-br from-primary-50 to-primary-100 border-2 border-primary-200 rounded-lg hover:shadow-lg transition-all hover:scale-105">
                <i data-feather="briefcase" class="w-8 h-8 text-primary-600 mb-3"></i>
                <h3 class="text-lg font-bold text-primary-900">Workstation Report</h3>
                <p class="text-sm text-primary-700 mt-2">Performance by workstation</p>
            </a>

            <a href="{{ route('reports.repayment') }}" class="p-6 bg-gradient-to-br from-accent-50 to-accent-100 border-2 border-accent-200 rounded-lg hover:shadow-lg transition-all hover:scale-105">
                <i data-feather="credit-card" class="w-8 h-8 text-accent-600 mb-3"></i>
                <h3 class="text-lg font-bold text-accent-900">Repayment Report</h3>
                <p class="text-sm text-accent-700 mt-2">Track payment statistics</p>
            </a>

            <a href="{{ route('reports.loan_disbursal') }}" class="p-6 bg-gradient-to-br from-success-50 to-success-100 border-2 border-success-200 rounded-lg hover:shadow-lg transition-all hover:scale-105">
                <i data-feather="trending-up" class="w-8 h-8 text-success-600 mb-3"></i>
                <h3 class="text-lg font-bold text-success-900">Loan Disbursal Report</h3>
                <p class="text-sm text-success-700 mt-2">Loan distribution analysis</p>
            </a>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <x-stat-card 
                title="Total Members" 
                value="{{ $totalMembers ?? 0 }}" 
                color="primary"
            />
            <x-stat-card 
                title="Total Loans" 
                value="{{ $totalLoans ?? 0 }}" 
                color="accent"
            />
            <x-stat-card 
                title="Total Disbursed" 
                value="₦{{ number_format($totalDisbursed ?? 0, 0) }}" 
                color="success"
            />
            <x-stat-card 
                title="Total Repaid" 
                value="₦{{ number_format($totalRepaid ?? 0, 0) }}" 
                color="warning"
            />
        </div>
    </div>

    @push('scripts')
    <script>
        feather.replace();
    </script>
    @endpush
</x-app-layout>

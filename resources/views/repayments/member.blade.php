<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <a href="{{ route('repayments.index') }}" class="text-primary-600 hover:text-primary-800 transition-colors">
                        <i data-feather="arrow-left" class="w-5 h-5"></i>
                    </a>
                    <h1 class="text-3xl font-bold text-secondary-900">{{ $member->full_name }}</h1>
                </div>
                <p class="text-secondary-500">Member Details & Repayments</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Member Info Card -->
        <x-card title="Member Information" bordered>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                <div>
                    <p class="text-xs text-secondary-500 font-medium">Phone Number</p>
                    <p class="text-lg font-semibold text-secondary-900 mt-1">{{ $member->phone_number }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary-500 font-medium">Place of Duty</p>
                    <p class="text-lg font-semibold text-secondary-900 mt-1">{{ $member->place_of_duty ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary-500 font-medium">Check Number</p>
                    <p class="text-lg font-semibold text-secondary-900 mt-1">{{ $member->check_number ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs text-secondary-500 font-medium">Workstation</p>
                    <p class="text-lg font-semibold text-secondary-900 mt-1">
                        @if($member->workstation)
                            {{ $member->workstation->name }}
                        @else
                            N/A
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-xs text-secondary-500 font-medium">Member Since</p>
                    <p class="text-lg font-semibold text-secondary-900 mt-1">{{ $member->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </x-card>

        <!-- Loans Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-stat-card 
                title="Active Loans" 
                value="{{ $loans->filter(fn($l) => $l['loan']->status === 'active')->count() }}"
                color="accent"
            >
                <i data-feather="briefcase" class="w-12 h-12" slot="icon"></i>
            </x-stat-card>

            <x-stat-card 
                title="Total Outstanding" 
                value="TZS {{ number_format($loans->sum('outstanding'), 0) }}"
                color="warning"
            >
                <i data-feather="alert-circle" class="w-12 h-12" slot="icon"></i>
            </x-stat-card>

            <x-stat-card 
                title="Total Paid" 
                value="TZS {{ number_format($loans->sum('paid_amount'), 0) }}"
                color="success"
            >
                <i data-feather="check-circle" class="w-12 h-12" slot="icon"></i>
            </x-stat-card>
        </div>

        <!-- Loan History -->
        <x-card title="Loan History" bordered>
            @if ($loans->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-secondary-50 border-b border-secondary-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Loan ID</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Principal</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Interest</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Total Due</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Paid</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Outstanding</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Status</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Created</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-secondary-200">
                            @foreach ($loans as $loanData)
                                @php
                                    $loan = $loanData['loan'];
                                    $repaymentPercent = $loanData['total_amount'] > 0 ? ($loanData['paid_amount'] / $loanData['total_amount']) * 100 : 0;
                                @endphp
                                <tr class="hover:bg-secondary-50 transition-colors cursor-pointer" onclick="document.getElementById('loan-{{ $loan->id }}').scrollIntoView({behavior: 'smooth'})">
                                    <td class="px-6 py-4 font-semibold text-secondary-900">#{{ $loan->id }}</td>
                                    <td class="px-6 py-4 text-secondary-700">TZS {{ number_format($loanData['principal'], 2) }}</td>
                                    <td class="px-6 py-4 text-secondary-700">TZS {{ number_format($loanData['interest'], 2) }}</td>
                                    <td class="px-6 py-4 font-medium text-secondary-900">TZS {{ number_format($loanData['total_amount'], 2) }}</td>
                                    <td class="px-6 py-4 text-success-600 font-medium">TZS {{ number_format($loanData['paid_amount'], 2) }}</td>
                                    <td class="px-6 py-4 text-warning-600 font-medium">TZS {{ number_format($loanData['outstanding'], 2) }}</td>
                                    <td class="px-6 py-4">
                                        <x-badge 
                                            :variant="$loan->status === 'active' ? 'warning' : ($loan->status === 'completed' ? 'success' : 'danger')"
                                        >
                                            {{ ucfirst($loan->status) }}
                                        </x-badge>
                                    </td>
                                    <td class="px-6 py-4 text-secondary-700">{{ $loan->created_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <i data-feather="inbox" class="w-16 h-16 text-secondary-300 mx-auto mb-4"></i>
                    <p class="text-secondary-500">This member has no loans</p>
                </div>
            @endif
        </x-card>

        <!-- Loans & Repayments Tabs -->
        <x-card title="Loan Details & Repayments" bordered>
            @if ($loans->count() > 0)
                <div class="space-y-6">
                    @foreach ($loans as $loanData)
                        @php
                            $loan = $loanData['loan'];
                            $repaymentPercent = $loanData['total_amount'] > 0 ? ($loanData['paid_amount'] / $loanData['total_amount']) * 100 : 0;
                        @endphp
                        <div id="loan-{{ $loan->id }}" class="border border-secondary-200 rounded-lg p-6 hover:shadow-lg transition-all">
                            <!-- Loan Header -->
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-secondary-900">Loan #{{ $loan->id }}</h3>
                                    <p class="text-sm text-secondary-500 mt-1">Created: {{ $loan->created_at->format('d M Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <x-badge 
                                        :variant="$loan->status === 'active' ? 'warning' : ($loan->status === 'completed' ? 'success' : 'danger')"
                                    >
                                        {{ ucfirst($loan->status) }}
                                    </x-badge>
                                </div>
                            </div>

                            <!-- Loan Details -->
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6 bg-secondary-50 p-4 rounded-lg">
                                <div>
                                    <p class="text-xs text-secondary-500">Principal</p>
                                    <p class="font-semibold text-secondary-900">TZS {{ number_format($loanData['principal'], 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary-500">Interest Rate</p>
                                    <p class="font-semibold text-secondary-900">{{ $loanData['interest'] > 0 ? number_format($loan->interest_rate, 2) : '0' }}%</p>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary-500">Total Due</p>
                                    <p class="font-semibold text-secondary-900">TZS {{ number_format($loanData['total_amount'], 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary-500">Paid</p>
                                    <p class="font-semibold text-success-600">TZS {{ number_format($loanData['paid_amount'], 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-secondary-500">Outstanding</p>
                                    <p class="font-semibold text-warning-600">TZS {{ number_format($loanData['outstanding'], 2) }}</p>
                                </div>
                            </div>

                            <!-- Progress Bar -->
                            <div class="mb-6">
                                <div class="flex justify-between items-center mb-2">
                                    <p class="text-sm font-medium text-secondary-700">Repayment Progress</p>
                                    <p class="text-sm font-semibold text-secondary-900">{{ number_format($repaymentPercent, 1) }}%</p>
                                </div>
                                <div class="w-full bg-secondary-200 rounded-full h-3 overflow-hidden">
                                    <div class="bg-gradient-to-r from-success-500 to-success-600 h-full transition-all" style="width: {{ $repaymentPercent }}%"></div>
                                </div>
                            </div>

                            <!-- Repayment History -->
                            @if ($loanData['repayments']->count() > 0)
                                <div class="mt-4">
                                    <p class="font-semibold text-secondary-900 mb-3">Repayment History</p>
                                    <div class="space-y-2 bg-secondary-50 p-4 rounded-lg">
                                        @foreach ($loanData['repayments'] as $repayment)
                                            <div class="flex items-center justify-between p-2 hover:bg-secondary-100 rounded transition-colors">
                                                <div>
                                                    <p class="text-sm font-medium text-secondary-900">TZS {{ number_format($repayment->amount, 2) }}</p>
                                                    <p class="text-xs text-secondary-500">{{ \Carbon\Carbon::parse($repayment->payment_date)->format('d M Y') }}</p>
                                                </div>
                                                <p class="text-xs text-secondary-500">Recorded: {{ $repayment->created_at->format('d M Y H:i') }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Record Repayment Button -->
                            @if ($loan->status === 'active' && $loanData['outstanding'] > 0)
                                <div class="mt-4 pt-4 border-t border-secondary-200">
                                    <form action="{{ route('repayments.store') }}" method="POST" class="space-y-4">
                                        @csrf
                                        <input type="hidden" name="loan_id" value="{{ $loan->id }}">

                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-secondary-700 mb-2">Repayment Amount</label>
                                                <input
                                                    type="number"
                                                    name="amount"
                                                    step="0.01"
                                                    max="{{ $loanData['outstanding'] }}"
                                                    placeholder="Enter amount"
                                                    class="w-full px-3 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                                                    required
                                                >
                                                <p class="text-xs text-secondary-500 mt-1">Max: TZS {{ number_format($loanData['outstanding'], 2) }}</p>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-secondary-700 mb-2">Payment Date</label>
                                                <input
                                                    type="date"
                                                    name="payment_date"
                                                    value="{{ date('Y-m-d') }}"
                                                    class="w-full px-3 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                                                    required
                                                >
                                            </div>
                                        </div>

                                        <button type="submit" class="w-full px-4 py-2 bg-success-600 text-white rounded-lg hover:bg-success-700 transition-colors font-medium">
                                            <i data-feather="check-circle" class="w-4 h-4 inline mr-2"></i>
                                            Record Repayment
                                        </button>
                                    </form>
                                </div>
                            @else
                                @if ($loan->status === 'completed')
                                    <div class="mt-4 pt-4 border-t border-secondary-200">
                                        <div class="p-4 bg-success-50 border border-success-200 rounded-lg">
                                            <p class="text-sm font-medium text-success-900">
                                                <i data-feather="check-circle" class="w-4 h-4 inline mr-2"></i>
                                                This loan has been fully repaid!
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i data-feather="inbox" class="w-16 h-16 text-secondary-300 mx-auto mb-4"></i>
                    <p class="text-secondary-500">This member has no loans</p>
                </div>
            @endif
        </x-card>
    </div>

    @push('scripts')
    <script>
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    </script>
    @endpush
</x-app-layout>

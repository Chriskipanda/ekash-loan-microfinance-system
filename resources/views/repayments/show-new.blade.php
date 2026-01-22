<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900">Repayments - {{ $loan->member->first_name ?? 'Loan' }}</h1>
            <p class="text-secondary-500 mt-1">Loan #{{ $loan->id }} | Amount: ₦{{ number_format($loan->amount, 0) }}</p>
        </div>
    </x-slot>

    <x-slot name="actions">
        @if($loan->status === 'active')
        <button @click="$dispatch('open-repayment-modal')" class="inline-flex items-center gap-2 px-4 py-2 bg-success-600 hover:bg-success-700 text-white rounded-lg transition-colors">
            <i data-feather="plus" class="w-4 h-4"></i>
            Record Payment
        </button>
        @endif
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Statistics -->
        <x-stat-card 
            title="Loan Amount" 
            value="₦{{ number_format($loan->amount, 0) }}" 
            color="primary"
        />

        <x-stat-card 
            title="Total Interest" 
            value="₦{{ number_format(($loan->amount * $loan->interest_rate / 100), 0) }}" 
            color="warning"
        />

        <x-stat-card 
            title="Paid Amount" 
            value="₦{{ number_format($totalRepaid ?? 0, 0) }}" 
            color="success"
        />

        <x-stat-card 
            title="Outstanding" 
            value="₦{{ number_format(($loan->amount - ($totalRepaid ?? 0)), 0) }}" 
            color="accent"
        />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
        <!-- Repayment Schedule -->
        <div class="lg:col-span-2">
            <x-card title="Repayment History" :subtitle="count($repayments ?? []) . ' payments'" bordered>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-secondary-200 bg-secondary-50">
                                <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Method</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-secondary-700 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($repayments ?? [] as $repayment)
                            <tr class="border-b border-secondary-200 hover:bg-secondary-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-secondary-900">{{ $repayment->payment_date->format('M d, Y') }}</td>
                                <td class="px-6 py-4 font-semibold text-secondary-900">₦{{ number_format($repayment->amount, 0) }}</td>
                                <td class="px-6 py-4 text-secondary-700">{{ $repayment->payment_method ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <x-badge variant="success">Confirmed</x-badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button class="p-2 text-secondary-600 hover:bg-secondary-100 rounded-lg transition-colors">
                                        <i data-feather="eye" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <p class="text-secondary-500">No repayments recorded yet</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <!-- Loan Details -->
        <div class="space-y-6">
            <x-card title="Loan Details" bordered>
                <div class="space-y-4">
                    <div class="py-2 border-b border-secondary-200">
                        <p class="text-sm text-secondary-600 mb-1">Member</p>
                        <p class="font-medium text-secondary-900">{{ $loan->member->first_name ?? 'N/A' }} {{ $loan->member->last_name ?? '' }}</p>
                    </div>
                    <div class="py-2 border-b border-secondary-200">
                        <p class="text-sm text-secondary-600 mb-1">Duration</p>
                        <p class="font-medium text-secondary-900">{{ $loan->duration_months }} months</p>
                    </div>
                    <div class="py-2 border-b border-secondary-200">
                        <p class="text-sm text-secondary-600 mb-1">Interest Rate</p>
                        <p class="font-medium text-secondary-900">{{ $loan->interest_rate }}%</p>
                    </div>
                    <div class="py-2 border-b border-secondary-200">
                        <p class="text-sm text-secondary-600 mb-1">Disbursed On</p>
                        <p class="font-medium text-secondary-900">{{ $loan->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="py-2">
                        <p class="text-sm text-secondary-600 mb-1">Status</p>
                        <x-badge :variant="$loan->status === 'active' ? 'accent' : 'success'" size="lg">
                            {{ ucfirst($loan->status) }}
                        </x-badge>
                    </div>
                </div>
            </x-card>

            <x-card title="Payment Progress" bordered>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-medium text-secondary-900">Total Paid</span>
                            <span class="text-sm font-semibold text-primary-600">{{ round((($totalRepaid ?? 0) / $loan->amount) * 100, 1) }}%</span>
                        </div>
                        <div class="w-full bg-secondary-200 rounded-full h-2">
                            <div class="bg-gradient-primary h-2 rounded-full transition-all" style="width: {{ min(100, round((($totalRepaid ?? 0) / $loan->amount) * 100, 1)) }}%"></div>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>

    @push('scripts')
    <script>
        feather.replace();
    </script>
    @endpush
</x-app-layout>

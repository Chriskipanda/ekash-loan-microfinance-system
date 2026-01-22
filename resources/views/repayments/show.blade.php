<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Repayment Management for Loan #') . $loan->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Loan Summary Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Loan Summary</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">For member: {{ $loan->member->full_name }}</p>
                    <div class="mt-5 border-t border-gray-200">
                        <dl class="sm:divide-y sm:divide-gray-200">
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Principal</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">TZS {{ number_format($loan->principal, 2) }}</dd>
                            </div>
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Total Repaid</dt>
                                <dd class="mt-1 text-sm text-green-600 sm:mt-0 sm:col-span-2">TZS {{ number_format($loan->repayments->sum('amount'), 2) }}</dd>
                            </div>
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Remaining Balance</dt>
                                <dd class="mt-1 text-sm font-bold text-red-600 sm:mt-0 sm:col-span-2">TZS {{ number_format($loan->principal - $loan->repayments->sum('amount'), 2) }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Record a Payment Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Record a New Payment</h3>
                    <form method="POST" action="{{ route('repayments.store') }}" class="mt-6 space-y-6">
                        @csrf
                        <input type="hidden" name="loan_id" value="{{ $loan->id }}">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="amount" :value="__('Amount (TZS)')" />
                                <x-text-input id="amount" class="block mt-1 w-full" type="number" name="amount" required step="0.01" />
                            </div>
                            <div>
                                <x-input-label for="payment_date" :value="__('Payment Date')" />
                                <x-text-input id="payment_date" class="block mt-1 w-full" type="date" name="payment_date" :value="date('Y-m-d')" required />
                            </div>
                            <div class="flex items-end">
                                <x-primary-button>{{ __('Save Payment') }}</x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Payment History Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Payment History</h3>
                    <div class="overflow-x-auto mt-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($loan->repayments()->latest()->get() as $repayment)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $repayment->payment_date }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">TZS {{ number_format($repayment->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="2" class="text-center py-4 text-gray-500">No payments have been recorded for this loan yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

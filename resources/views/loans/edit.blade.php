<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-3xl text-secondary-900">
                    Edit Loan
                </h2>
                <p class="text-secondary-500 mt-1">Member: {{ $loan->member->full_name }}</p>
            </div>
            <a href="{{ route('repayments.member', $loan->member_id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-secondary-100 text-secondary-700 rounded-lg hover:bg-secondary-200 transition-colors">
                <i data-feather="arrow-left" class="w-5 h-5"></i>
                Back
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Loan Edit Form -->
        <form method="POST" action="{{ route('loans.update', $loan) }}" class="space-y-6">
            @csrf
            @method('PATCH')

            <x-card title="Loan Information" bordered>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Member</label>
                        <input type="text" value="{{ $loan->member->full_name }}" disabled class="w-full px-4 py-2 border border-secondary-300 rounded-lg bg-secondary-50 text-secondary-700">
                        <p class="text-xs text-secondary-500 mt-1">Phone: {{ $loan->member->phone_number }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Loan Status</label>
                        <select name="status" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500" required>
                            <option value="active" {{ $loan->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ $loan->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="defaulted" {{ $loan->status === 'defaulted' ? 'selected' : '' }}>Defaulted</option>
                        </select>
                        @error('status') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Principal Amount</label>
                        <input type="number" name="principal" value="{{ $loan->principal }}" step="0.01" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500" required>
                        @error('principal') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Interest Rate (%)</label>
                        <input type="number" name="interest_rate" value="{{ $loan->interest_rate }}" step="0.01" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500" required>
                        @error('interest_rate') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Start Date</label>
                        <input type="date" name="start_date" value="{{ $loan->start_date }}" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500" required>
                        @error('start_date') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Purpose</label>
                        <input type="text" name="purpose" value="{{ $loan->purpose }}" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500" placeholder="Optional">
                        @error('purpose') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </x-card>

            <!-- Loan Summary -->
            <x-card title="Loan Summary" bordered>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div>
                        <p class="text-sm text-secondary-600 mb-1">Principal</p>
                        <p class="text-lg font-semibold text-secondary-900">TZS {{ number_format($loan->principal, 0) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-secondary-600 mb-1">Interest</p>
                        @php
                            $interest = ($loan->principal * $loan->interest_rate) / 100;
                        @endphp
                        <p class="text-lg font-semibold text-secondary-900">TZS {{ number_format($interest, 0) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-secondary-600 mb-1">Total Due</p>
                        <p class="text-lg font-semibold text-secondary-900">TZS {{ number_format($loan->principal + $interest, 0) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-secondary-600 mb-1">Total Paid</p>
                        @php
                            $paidAmount = $loan->repayments()->sum('amount');
                        @endphp
                        <p class="text-lg font-semibold text-success-600">TZS {{ number_format($paidAmount, 0) }}</p>
                    </div>
                </div>
            </x-card>

            <!-- Repayment History -->
            @if($loan->repayments->count() > 0)
                <x-card title="Repayment History" bordered>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-secondary-50 border-b border-secondary-200">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Amount</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Payment Date</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Recorded Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-secondary-200">
                                @foreach ($loan->repayments as $repayment)
                                    <tr class="hover:bg-secondary-50 transition-colors">
                                        <td class="px-6 py-4 font-semibold text-secondary-900">TZS {{ number_format($repayment->amount, 0) }}</td>
                                        <td class="px-6 py-4 text-secondary-700">{{ \Carbon\Carbon::parse($repayment->payment_date)->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-secondary-700">{{ $repayment->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card>
            @endif

            <!-- Action Buttons -->
            <div class="bg-white border border-secondary-200 rounded-lg shadow-sm p-6 sticky bottom-0 flex justify-between items-center gap-3">
                <div>
                    @if($loan->repayments()->count() === 0)
                        <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this loan? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-danger-600 text-white rounded-lg hover:bg-danger-700 transition-colors">
                                <i data-feather="trash-2" class="w-5 h-5"></i>
                                Delete Loan
                            </button>
                        </form>
                    @else
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-secondary-100 text-secondary-500 rounded-lg cursor-not-allowed" title="Cannot delete loan with repayments">
                            <i data-feather="lock" class="w-5 h-5"></i>
                            <span>Delete Disabled (Has Repayments)</span>
                        </div>
                    @endif
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('repayments.member', $loan->member_id) }}" class="px-4 py-2 text-sm font-medium text-secondary-700 bg-secondary-100 rounded-lg hover:bg-secondary-200 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-medium">
                        <i data-feather="save" class="w-5 h-5 inline mr-2"></i>
                        Update Loan
                    </button>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    </script>
    @endpush
</x-app-layout>

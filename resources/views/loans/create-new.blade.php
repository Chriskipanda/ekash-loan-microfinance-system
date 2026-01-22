<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900">Disburse New Loan</h1>
            <p class="text-secondary-500 mt-1">Create and disburse a new loan to a member</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form -->
        <div class="lg:col-span-2">
            <x-card bordered>
                <form method="POST" action="{{ route('loans.store') }}" class="space-y-6">
                    @csrf

                    <!-- Member Selection -->
                    <div>
                        <h3 class="text-lg font-semibold text-secondary-900 mb-4">Loan Details</h3>
                        
                        <x-form-group label="Member" required error="{{ $errors->first('member_id') }}">
                            <select name="member_id" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500" required>
                                <option value="">-- Select Member --</option>
                                @foreach($members ?? [] as $member)
                                    <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                        {{ $member->first_name }} {{ $member->last_name }}
                                    </option>
                                @endforeach
                            </select>
                            @if($errors->has('member_id'))
                                <p class="mt-1 text-sm text-danger-600">{{ $errors->first('member_id') }}</p>
                            @endif
                        </x-form-group>
                    </div>

                    <!-- Loan Amount & Duration -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-form-group label="Loan Amount (₦)" required error="{{ $errors->first('amount') }}">
                            <x-input 
                                type="number"
                                name="amount" 
                                placeholder="50000"
                                value="{{ old('amount') }}"
                                :error="$errors->has('amount')"
                                step="1000"
                                min="0"
                            />
                        </x-form-group>

                        <x-form-group label="Duration (Months)" required error="{{ $errors->first('duration_months') }}">
                            <x-input 
                                type="number"
                                name="duration_months" 
                                placeholder="12"
                                value="{{ old('duration_months') }}"
                                :error="$errors->has('duration_months')"
                                min="1"
                                max="60"
                            />
                        </x-form-group>
                    </div>

                    <!-- Interest Rate -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-form-group label="Interest Rate (%)" required error="{{ $errors->first('interest_rate') }}">
                            <x-input 
                                type="number"
                                name="interest_rate" 
                                placeholder="10"
                                value="{{ old('interest_rate', 10) }}"
                                :error="$errors->has('interest_rate')"
                                step="0.1"
                                min="0"
                            />
                        </x-form-group>

                        <x-form-group label="Workstation" error="{{ $errors->first('workstation_id') }}">
                            <select name="workstation_id" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                                <option value="">-- Select Workstation --</option>
                                @foreach($workstations ?? [] as $workstation)
                                    <option value="{{ $workstation->id }}" {{ old('workstation_id') == $workstation->id ? 'selected' : '' }}>
                                        {{ $workstation->name }}
                                    </option>
                                @endforeach
                            </select>
                        </x-form-group>
                    </div>

                    <!-- Purpose & Notes -->
                    <div>
                        <x-form-group label="Purpose of Loan" hint="Brief description of loan purpose">
                            <x-textarea 
                                name="purpose" 
                                placeholder="e.g., Business expansion, inventory purchase..."
                                :error="$errors->has('purpose')"
                                rows="3"
                            >{{ old('purpose') }}</x-textarea>
                        </x-form-group>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex gap-3 pt-6 border-t border-secondary-200">
                        <x-button type="submit" variant="primary">
                            <i data-feather="plus-circle" class="w-4 h-4"></i>
                            Disburse Loan
                        </x-button>
                        <a href="{{ route('loans.index') }}" class="px-4 py-2 border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>
            </x-card>
        </div>

        <!-- Info Panel -->
        <div class="space-y-6">
            <x-card title="Loan Calculation" bordered>
                <div id="loanCalc" class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-secondary-200">
                        <span class="text-secondary-600">Principal</span>
                        <span id="principal" class="font-medium text-secondary-900">₦0</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-secondary-200">
                        <span class="text-secondary-600">Interest</span>
                        <span id="interest" class="font-medium text-secondary-900">₦0</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-secondary-200">
                        <span class="text-secondary-600">Total Amount</span>
                        <span id="totalAmount" class="font-bold text-lg text-primary-600">₦0</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-secondary-600">Monthly Payment</span>
                        <span id="monthlyPayment" class="font-medium text-success-600">₦0</span>
                    </div>
                </div>
            </x-card>

            <x-card title="Requirements" bordered>
                <div class="space-y-2">
                    <p class="flex items-center gap-2 text-sm">
                        <i data-feather="check-circle" class="w-4 h-4 text-success-600"></i>
                        Member must be registered
                    </p>
                    <p class="flex items-center gap-2 text-sm">
                        <i data-feather="check-circle" class="w-4 h-4 text-success-600"></i>
                        No pending dues
                    </p>
                    <p class="flex items-center gap-2 text-sm">
                        <i data-feather="check-circle" class="w-4 h-4 text-success-600"></i>
                        Valid contact info
                    </p>
                </div>
            </x-card>
        </div>
    </div>

    @push('scripts')
    <script>
        function calculateLoan() {
            const amount = parseFloat(document.querySelector('input[name="amount"]')?.value) || 0;
            const duration = parseFloat(document.querySelector('input[name="duration_months"]')?.value) || 1;
            const rate = parseFloat(document.querySelector('input[name="interest_rate"]')?.value) || 10;

            const monthlyRate = (rate / 100) / 12;
            const interest = amount * (rate / 100) * (duration / 12);
            const totalAmount = amount + interest;
            const monthlyPayment = totalAmount / duration;

            document.getElementById('principal').textContent = '₦' + amount.toLocaleString('en-NG', { maximumFractionDigits: 0 });
            document.getElementById('interest').textContent = '₦' + interest.toLocaleString('en-NG', { maximumFractionDigits: 0 });
            document.getElementById('totalAmount').textContent = '₦' + totalAmount.toLocaleString('en-NG', { maximumFractionDigits: 0 });
            document.getElementById('monthlyPayment').textContent = '₦' + monthlyPayment.toLocaleString('en-NG', { maximumFractionDigits: 0 });
        }

        document.addEventListener('DOMContentLoaded', function() {
            calculateLoan();
            document.querySelector('input[name="amount"]')?.addEventListener('input', calculateLoan);
            document.querySelector('input[name="duration_months"]')?.addEventListener('input', calculateLoan);
            document.querySelector('input[name="interest_rate"]')?.addEventListener('input', calculateLoan);
            feather.replace();
        });
    </script>
    @endpush
</x-app-layout>

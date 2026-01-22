<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-3xl text-secondary-900">
                    {{ __('Edit Member: ') . $member->full_name }}
                </h2>
                <p class="text-secondary-500 mt-1">Update member details and information</p>
            </div>
            <a href="{{ route('members.show', $member) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-secondary-100 text-secondary-700 rounded-lg hover:bg-secondary-200 transition-colors">
                <i data-feather="arrow-left" class="w-5 h-5"></i>
                Back
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Edit Form -->
        <form x-data="{ isSubmitting: false }" @submit="isSubmitting = true" method="POST" action="{{ route('members.update', $member) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <!-- Member Details Form -->
            <x-card title="Member Details" bordered>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Full Name</label>
                        <input type="text" name="full_name" value="{{ $member->full_name }}" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500" required>
                        @error('full_name') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Check Number</label>
                        <input type="text" name="check_number" value="{{ $member->check_number }}" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500" required>
                        @error('check_number') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Phone Number</label>
                        <input type="text" name="phone_number" value="{{ $member->phone_number }}" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                        @error('phone_number') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Workstation</label>
                        <select name="workstation_id" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500" required>
                            <option value="">Select Workstation</option>
                            @foreach($workstations as $ws)
                                <option value="{{ $ws->id }}" {{ $member->workstation_id === $ws->id ? 'selected' : '' }}>{{ $ws->name }}</option>
                            @endforeach
                        </select>
                        @error('workstation_id') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Place of Duty</label>
                        <input type="text" name="place_of_duty" value="{{ $member->place_of_duty }}" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                        @error('place_of_duty') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Region</label>
                        <input type="text" name="region" value="{{ $member->region }}" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                        @error('region') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">District</label>
                        <input type="text" name="district" value="{{ $member->district }}" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                        @error('district') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Ward</label>
                        <input type="text" name="ward" value="{{ $member->ward }}" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                        @error('ward') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">Street</label>
                        <input type="text" name="street" value="{{ $member->street }}" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                        @error('street') <p class="text-danger-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </x-card>

            <!-- Loan History (Read-only) -->
            @if($member->loans->count() > 0)
                <x-card title="Loan History" subtitle="Member's loans and repayments" bordered>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-secondary-50 border-b border-secondary-200">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Loan ID</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Principal</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Interest Rate</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Status</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Created</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-secondary-200">
                                @foreach ($member->loans as $loan)
                                    <tr class="hover:bg-secondary-50 transition-colors">
                                        <td class="px-6 py-4 font-semibold text-secondary-900">#{{ $loan->id }}</td>
                                        <td class="px-6 py-4 text-secondary-700">TZS {{ number_format($loan->principal, 0) }}</td>
                                        <td class="px-6 py-4 text-secondary-700">{{ $loan->interest_rate }}%</td>
                                        <td class="px-6 py-4">
                                            <x-badge 
                                                :variant="$loan->status === 'active' ? 'warning' : ($loan->status === 'completed' ? 'success' : 'danger')"
                                            >
                                                {{ ucfirst($loan->status) }}
                                            </x-badge>
                                        </td>
                                        <td class="px-6 py-4 text-secondary-700">{{ $loan->created_at->format('d M Y') }}</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('repayments.member', $member->id) }}" class="inline-flex items-center gap-1 text-primary-600 hover:text-primary-800 transition-colors text-sm" title="View Repayments">
                                                <i data-feather="credit-card" class="w-4 h-4"></i>
                                                Repayments
                                            </a>
                                        </td>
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
                    @if($allLoansCompleted || $member->loans->count() === 0)
                        <form action="{{ route('members.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this member? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-danger-600 text-white rounded-lg hover:bg-danger-700 transition-colors">
                                <i data-feather="trash-2" class="w-5 h-5"></i>
                                Delete Member
                            </button>
                        </form>
                    @else
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-secondary-100 text-secondary-500 rounded-lg cursor-not-allowed" title="Member has active loans">
                            <i data-feather="lock" class="w-5 h-5"></i>
                            <span>Delete Disabled (Active Loans)</span>
                        </div>
                    @endif
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('members.show', $member) }}" class="px-4 py-2 text-sm font-medium text-secondary-700 bg-secondary-100 rounded-lg hover:bg-secondary-200 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" :disabled="isSubmitting" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors font-medium">
                        <span x-show="!isSubmitting">
                            <i data-feather="save" class="w-5 h-5 inline mr-2"></i>
                            Update Member
                        </span>
                        <span x-show="isSubmitting" class="inline-flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Updating...
                        </span>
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

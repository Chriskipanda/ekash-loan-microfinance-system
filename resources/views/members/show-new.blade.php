<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-secondary-900">{{ $member->full_name }}</h1>
                <p class="text-secondary-500 mt-1">{{ $member->phone_number ?? 'N/A' }} • {{ $member->place_of_duty ?? 'N/A' }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('members.edit', $member) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                    <i data-feather="edit-2" class="w-5 h-5"></i>
                    Edit Member
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Member Information -->
        <x-card title="Personal Information" bordered>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <p class="text-sm text-secondary-600 mb-1">Full Name</p>
                    <p class="text-lg font-medium text-secondary-900">{{ $member->full_name }}</p>
                </div>
                <div>
                    <p class="text-sm text-secondary-600 mb-1">Phone</p>
                    <p class="text-lg font-medium text-secondary-900">{{ $member->phone_number ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-secondary-600 mb-1">Place of Duty</p>
                    <p class="text-lg font-medium text-secondary-900">{{ $member->place_of_duty ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-secondary-600 mb-1">Check Number</p>
                    <p class="text-lg font-medium text-secondary-900">{{ $member->check_number ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-secondary-600 mb-1">Workstation</p>
                    <p class="text-lg font-medium text-secondary-900">{{ $member->workstation->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-secondary-600 mb-1">Member Since</p>
                    <p class="text-lg font-medium text-secondary-900">{{ $member->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </x-card>

        <!-- Loan Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <x-stat-card 
                title="Total Loans" 
                value="{{ $member->loans->count() }}"
                color="primary"
            >
                <i data-feather="briefcase" class="w-12 h-12" slot="icon"></i>
            </x-stat-card>

            <x-stat-card 
                title="Active Loans" 
                value="{{ $member->loans->where('status', 'active')->count() }}"
                color="accent"
            >
                <i data-feather="alert-circle" class="w-12 h-12" slot="icon"></i>
            </x-stat-card>

            <x-stat-card 
                title="Completed Loans" 
                value="{{ $member->loans->where('status', 'completed')->count() }}"
                color="success"
            >
                <i data-feather="check-circle" class="w-12 h-12" slot="icon"></i>
            </x-stat-card>

            <x-stat-card 
                title="Defaulted Loans" 
                value="{{ $member->loans->where('status', 'defaulted')->count() }}"
                color="danger"
            >
                <i data-feather="x-circle" class="w-12 h-12" slot="icon"></i>
            </x-stat-card>
        </div>

        <!-- Loan History Table -->
        <x-card title="Loan History" bordered>
            @if ($member->loans->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-secondary-50 border-b border-secondary-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Loan ID</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Principal</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Interest Rate</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Status</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-secondary-700">Created Date</th>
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
                                        <a href="{{ route('repayments.member', $member->id) }}" class="inline-flex items-center gap-1 text-primary-600 hover:text-primary-800 transition-colors" title="View Repayments">
                                            <i data-feather="credit-card" class="w-4 h-4"></i>
                                            Repayments
                                        </a>
                                    </td>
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
    </div>

    @push('scripts')
    <script>
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    </script>
    @endpush
</x-app-layout>

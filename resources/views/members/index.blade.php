<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900">Members Management</h1>
            <p class="text-secondary-500 mt-1">Manage and track all system members</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Key Performance Indicators -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-stat-card 
                title="Total Members" 
                value="{{ $totalMembers ?? 0 }}" 
                subtitle="Registered members"
                color="primary"
                icon="users"
            />
            <x-stat-card 
                title="Active Members" 
                value="{{ $activeMembers ?? 0 }}" 
                subtitle="With active loans"
                color="success"
                icon="check-circle"
            />
            <x-stat-card 
                title="Total Disbursed" 
                value="{{ number_format($totalLoans ?? 0, 0) }}" 
                subtitle="To members"
                color="accent"
                icon="dollar-sign"
            />
        </div>

        <!-- Search and Filter Section -->
        <x-card bordered>
            <form method="GET" action="{{ route('members.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                            <i data-feather="search" class="w-4 h-4 inline mr-1"></i>
                            Search Member
                        </label>
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Name, phone, or check number..." 
                            value="{{ request('search') }}"
                            class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-secondary-700 mb-2">
                            <i data-feather="sort-desc" class="w-4 h-4 inline mr-1"></i>
                            Sort By
                        </label>
                        <select name="sort" class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Latest Added</option>
                            <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest Added</option>
                            <option value="name-asc" {{ request('sort') === 'name-asc' ? 'selected' : '' }}>Name A-Z</option>
                            <option value="name-desc" {{ request('sort') === 'name-desc' ? 'selected' : '' }}>Name Z-A</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors flex items-center gap-2">
                        <i data-feather="search" class="w-4 h-4"></i>
                        Apply Filters
                    </button>
                    <a href="{{ route('members.index') }}" class="px-4 py-2 text-secondary-700 border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
                        <i data-feather="x" class="w-4 h-4 inline mr-1"></i>
                        Reset
                    </a>
                </div>
            </form>
        </x-card>

        <!-- Success Message -->
        @if (session('success'))
            <div class="px-6 py-4 bg-success-50 border border-success-200 rounded-lg flex items-center gap-3">
                <i data-feather="check-circle" class="w-5 h-5 text-success-600"></i>
                <p class="text-success-800">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Members Table -->
        <x-card title="All Members" :subtitle="($members->total() ?? 0) . ' member' . (($members->total() ?? 0) !== 1 ? 's' : '')" bordered>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2 border-secondary-200 bg-secondary-50">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Place of Duty</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-secondary-700 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                        <tr class="border-b border-secondary-200 hover:bg-secondary-50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-medium text-secondary-900">{{ $member->full_name }}</p>
                            </td>
                            <td class="px-6 py-4 text-secondary-700">{{ $member->phone_number ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-secondary-700">{{ $member->place_of_duty ?? $member->workstation?->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('members.show', $member) }}" class="p-2 text-primary-600 hover:bg-primary-100 rounded-lg transition-colors" title="View Profile">
                                        <i data-feather="eye" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('members.edit', $member) }}" class="p-2 text-accent-600 hover:bg-accent-100 rounded-lg transition-colors" title="Edit">
                                        <i data-feather="edit-2" class="w-4 h-4"></i>
                                    </a>
                                    @php
                                        $hasActiveOrDefaultedLoans = $member->loans->whereIn('status', ['active', 'defaulted'])->count() > 0;
                                    @endphp
                                    @if(!$hasActiveOrDefaultedLoans)
                                        <form action="{{ route('members.destroy', $member) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this member? This action cannot be undone.');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-danger-600 hover:bg-danger-100 rounded-lg transition-colors" title="Delete">
                                                <i data-feather="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="p-2 text-secondary-400 cursor-not-allowed hover:bg-transparent rounded-lg" title="Cannot delete member with active loans" disabled>
                                            <i data-feather="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <i data-feather="inbox" class="w-12 h-12 text-secondary-300"></i>
                                    <p class="text-secondary-500 text-lg">No members found</p>
                                    <a href="{{ route('members.create') }}" class="text-primary-600 hover:text-primary-700 font-medium">
                                        Add your first member →
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($members->hasPages())
            <div class="flex justify-between items-center pt-4 border-t border-secondary-200">
                <div>
                    {{ $members->links() }}
                </div>
            </div>
            @endif
        </x-card>
    </div>

    @push('scripts')
    <script>
        feather.replace();
    </script>
    @endpush
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900">Members Management</h1>
            <p class="text-secondary-500 mt-1">Manage and track all system members</p>
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-button href="{{ route('members.create') }}" variant="primary">
            <i data-feather="plus" class="w-4 h-4"></i>
            Add Member
        </x-button>
    </x-slot>

    <div class="space-y-6">
        <!-- Search and Filter Section -->
        <x-card bordered>
            <form method="GET" action="{{ route('members.index') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <x-input 
                        type="text" 
                        name="search" 
                        placeholder="Search by name or phone..." 
                        value="{{ request('search') }}"
                    />
                </div>
                <x-button type="submit" variant="primary" size="md">
                    <i data-feather="search" class="w-4 h-4"></i>
                    Search
                </x-button>
            </form>
        </x-card>

        <!-- Members Table -->
        <x-card title="All Members" :subtitle="(isset($members) ? count($members) : 0) . ' members'" bordered>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2 border-secondary-200 bg-secondary-50">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase">Active Loans</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-secondary-700 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members ?? [] as $member)
                        <tr class="border-b border-secondary-200 hover:bg-secondary-50 transition-colors">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-secondary-900">{{ $member->first_name }} {{ $member->last_name }}</p>
                                    <p class="text-sm text-secondary-500">ID: {{ $member->id }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-secondary-700">{{ $member->phone }}</td>
                            <td class="px-6 py-4 text-secondary-700">{{ $member->email ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <x-badge variant="success">Active</x-badge>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block bg-primary-100 text-primary-800 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $member->loans_count ?? 0 }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('members.show', $member) }}" class="p-2 text-primary-600 hover:bg-primary-100 rounded-lg transition-colors" title="View">
                                        <i data-feather="eye" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('members.edit', $member) }}" class="p-2 text-accent-600 hover:bg-accent-100 rounded-lg transition-colors" title="Edit">
                                        <i data-feather="edit-2" class="w-4 h-4"></i>
                                    </a>
                                    <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Are you sure?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-danger-600 hover:bg-danger-100 rounded-lg transition-colors" title="Delete">
                                            <i data-feather="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <i data-feather="inbox" class="w-12 h-12 text-secondary-300"></i>
                                    <p class="text-secondary-500 text-lg">No members found</p>
                                    <a href="{{ route('members.create') }}" class="text-primary-600 hover:text-primary-700 font-medium">
                                        Create your first member →
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <!-- Pagination -->
        @if(isset($members) && $members->hasPages())
        <div class="flex justify-center">
            {{ $members->links() }}
        </div>
        @endif
    </div>

    @push('scripts')
    <script>
        feather.replace();
    </script>
    @endpush
</x-app-layout>

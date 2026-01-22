<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __($title) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Filters and Export -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 bg-white border-b border-gray-200 md:flex md:items-center md:justify-between">
                    <!-- Time Filters -->
                    <div class="flex items-center space-x-4 mb-4 md:mb-0">
                        <span class="text-sm font-medium text-gray-700">Filter by:</span>
                        <a href="{{ route('reports.loan_disbursal', ['period' => 'daily']) }}" class="px-3 py-1 text-sm rounded-md {{ $period == 'daily' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Daily</a>
                        <a href="{{ route('reports.loan_disbursal', ['period' => 'weekly']) }}" class="px-3 py-1 text-sm rounded-md {{ $period == 'weekly' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Weekly</a>
                        <a href="{{ route('reports.loan_disbursal', ['period' => 'monthly']) }}" class="px-3 py-1 text-sm rounded-md {{ $period == 'monthly' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Monthly</a>
                        <a href="{{ route('reports.loan_disbursal', ['period' => 'all']) }}" class="px-3 py-1 text-sm rounded-md {{ $period == 'all' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">All Time</a>
                    </div>

                    <!-- Export Buttons -->
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('reports.loan_disbursal', array_merge(request()->query(), ['export' => 'pdf'])) }}" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500">Export PDF</a>
                        <a href="{{ route('reports.loan_disbursal', array_merge(request()->query(), ['export' => 'csv'])) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500">Export Excel</a>
                    </div>
                </div>
            </div>

            <!-- Report Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Disbursal Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Workstation</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Principal Amount (TZS)</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($loans as $loan)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ is_string($loan->start_date) ? \Carbon\Carbon::parse($loan->start_date)->format('M d, Y') : $loan->start_date->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $loan->member->full_name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loan->member->workstation->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($loan->principal, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                            No loans were disbursed in the selected period.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

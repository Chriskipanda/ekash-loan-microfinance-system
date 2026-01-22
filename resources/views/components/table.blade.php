@props(['hover' => true, 'striped' => true])

<div class="overflow-x-auto">
    <table class="w-full">
        <thead>
            <tr class="bg-secondary-50 border-b-2 border-secondary-200">
                {{ $head }}
            </tr>
        </thead>
        <tbody>
            @if(isset($slot))
                @forelse($rows ?? [] as $row)
                    <tr @class([
                        'border-b border-secondary-200 transition-colors',
                        'hover:bg-secondary-50' => $hover,
                        'odd:bg-white even:bg-secondary-50' => $striped
                    ])>
                        {{ $row }}
                    </tr>
                @empty
                    <tr>
                        <td colspan="100%" class="px-6 py-8 text-center text-secondary-500">
                            <div class="flex flex-col items-center gap-2">
                                <i data-feather="inbox" class="w-8 h-8 opacity-50"></i>
                                <p>No data available</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            @else
                {{ $slot }}
            @endif
        </tbody>
    </table>
</div>

@props(['sortable' => false, 'sort' => null, 'direction' => 'asc'])

<th class="px-6 py-3 text-left text-xs font-semibold text-secondary-700 uppercase tracking-wider">
    @if($sortable)
        <a href="{{ route(request()->route()->getName(), array_merge(request()->all(), ['sort' => $sort, 'direction' => $direction === 'asc' ? 'desc' : 'asc'])) }}" class="hover:text-primary-600 transition-colors flex items-center gap-1">
            {{ $slot }}
            @if(request('sort') === $sort)
                @if(request('direction') === 'asc')
                    <i data-feather="chevron-up" class="w-4 h-4"></i>
                @else
                    <i data-feather="chevron-down" class="w-4 h-4"></i>
                @endif
            @endif
        </a>
    @else
        {{ $slot }}
    @endif
</th>

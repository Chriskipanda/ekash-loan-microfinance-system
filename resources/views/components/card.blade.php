@props(['title' => null, 'subtitle' => null, 'action' => null, 'hover' => false, 'bordered' => false])

<div @class([
    'bg-white rounded-lg shadow-card transition-all duration-300',
    'hover:shadow-lg hover:scale-[1.02]' => $hover,
    'border border-secondary-200' => $bordered,
])>
    @if($title)
    <div class="px-6 py-5 border-b border-secondary-100 flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold text-secondary-900">{{ $title }}</h3>
            @if($subtitle)
            <p class="text-sm text-secondary-500 mt-1">{{ $subtitle }}</p>
            @endif
        </div>
        @if($action)
        <div>{{ $action }}</div>
        @endif
    </div>
    @endif
    
    <div class="px-6 py-5">
        {{ $slot }}
    </div>
</div>

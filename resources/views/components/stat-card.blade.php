@props(['title', 'value', 'change' => null, 'changeType' => 'positive', 'icon' => null, 'color' => 'primary'])

<div class="backdrop-blur-md bg-white/60 border-l-4 border-{{ $color }}-500 rounded-2xl shadow-xl p-6 relative overflow-hidden" style="box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15); border-radius: 1.25rem;">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-secondary-600 text-sm font-medium">{{ $title }}</p>
            <p class="text-3xl font-bold text-secondary-900 mt-2 flex items-baseline gap-1">
                <span class="text-base font-semibold text-secondary-500">TZS</span>
                <span>
                    @if(is_numeric($value))
                        {{ number_format((float)$value) }}
                    @else
                        {{ $value }}
                    @endif
                </span>
            </p>
            @if($change)
            <div class="flex items-center gap-1 mt-2">
                <span @class([
                    'text-sm font-medium',
                    'text-success-600' => $changeType === 'positive',
                    'text-danger-600' => $changeType === 'negative'
                ])>
                    @if($changeType === 'positive')
                        ↑
                    @else
                        ↓
                    @endif
                    {{ $change }}
                </span>
                <span class="text-secondary-500 text-xs">vs last month</span>
            </div>
            @endif
        </div>
        @if($icon)
        <div class="absolute right-6 top-6 text-{{ $color }}-500 opacity-20 pointer-events-none select-none">
            <i data-feather="{{ $icon }}" class="w-24 h-24"></i>
        </div>
        @endif
    </div>
</div>

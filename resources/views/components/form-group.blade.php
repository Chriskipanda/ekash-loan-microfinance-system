@props(['label' => null, 'required' => false, 'error' => null, 'hint' => null])

<div class="mb-4">
    @if($label)
    <label @class([
        'block text-sm font-medium text-secondary-700 mb-2',
        'after:content-["*"] after:text-danger-500 after:ml-1' => $required
    ])>
        {{ $label }}
    </label>
    @endif
    
    {{ $slot }}
    
    @if($error)
    <p class="mt-1 text-sm text-danger-600 flex items-center gap-1">
        <i data-feather="alert-circle" class="w-4 h-4"></i>
        {{ $error }}
    </p>
    @endif
    
    @if($hint)
    <p class="mt-1 text-sm text-secondary-500">{{ $hint }}</p>
    @endif
</div>

@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center px-3 py-2 text-sm font-medium text-white bg-primary-500/20 rounded-lg'
            : 'flex items-center px-3 py-2 text-sm font-medium text-slate-300 rounded-lg hover:bg-slate-700/50 hover:text-white';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

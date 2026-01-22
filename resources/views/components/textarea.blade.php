@props(['error' => false, 'rows' => 4])

@php
$classes = 'w-full px-4 py-2 border rounded-lg font-medium text-secondary-900 placeholder-secondary-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 disabled:bg-secondary-50 disabled:cursor-not-allowed resize-none';

if ($error) {
    $classes .= ' border-danger-500 focus:ring-danger-500';
} else {
    $classes .= ' border-secondary-300 hover:border-secondary-400';
}
@endphp

<textarea @class([$classes]) rows="{{ $rows }}" {{ $attributes }}></textarea>

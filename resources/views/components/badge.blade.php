@props(['variant' => 'primary', 'size' => 'md'])

@php
$variantClasses = [
    'primary' => 'bg-primary-100 text-primary-800',
    'secondary' => 'bg-secondary-100 text-secondary-800',
    'accent' => 'bg-accent-100 text-accent-800',
    'success' => 'bg-success-100 text-success-800',
    'danger' => 'bg-danger-100 text-danger-800',
    'warning' => 'bg-warning-100 text-warning-800',
    'info' => 'bg-info-100 text-info-800',
];

$sizeClasses = [
    'sm' => 'px-2 py-1 text-xs',
    'md' => 'px-3 py-1 text-sm',
    'lg' => 'px-4 py-2 text-base',
];

$classes = "inline-block rounded-full font-medium {$variantClasses[$variant]} {$sizeClasses[$size]}";
@endphp

<span @class([$classes])>{{ $slot }}</span>

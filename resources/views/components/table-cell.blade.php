@props(['align' => 'left'])

<td @class([
    'px-6 py-4 text-sm text-secondary-900',
    'text-left' => $align === 'left',
    'text-center' => $align === 'center',
    'text-right' => $align === 'right',
])>
    {{ $slot }}
</td>

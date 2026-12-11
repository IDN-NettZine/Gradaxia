@props([
'variant' => 'default',
'size' => 'md',
])

@php
$base = 'inline-flex items-center rounded-full font-semibold whitespace-nowrap';

$variants = [
'default' => 'bg-gray-100 text-gray-700',
'success' => 'bg-green-100 text-green-700',
'warning' => 'bg-amber-100 text-amber-700',
'danger' => 'bg-red-100 text-red-700',
'info' => 'bg-blue-100 text-blue-700',
'primary' => 'bg-soft-mint text-deep-teal',
];

$sizes = [
'sm' => 'px-2 py-1 text-xs',
'md' => 'px-3 py-1.5 text-xs',
];
@endphp

<span {{ $attributes->class([
    $base,
    $variants[$variant] ?? $variants['default'],
    $sizes[$size] ?? $sizes['md'],
]) }}>
    {{ $slot }}
</span>
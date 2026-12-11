@props([
'variant' => 'primary',
'size' => 'md',
'type' => 'button',
'disabled' => false,
])

@php
$base = 'inline-flex items-center justify-center gap-2 font-semibold rounded-xl transition-all duration-200 focus:outline-none focus:ring-4 disabled:opacity-50 disabled:cursor-not-allowed';

$variants = [
'primary' => 'bg-primary text-white hover:bg-deep-teal focus:ring-soft-mint',
'secondary' => 'bg-soft-mint text-deep-teal hover:bg-[#d5f2ee] focus:ring-soft-mint',
'outline' => 'border border-border bg-white text-text-main hover:bg-background focus:ring-soft-mint',
'danger' => 'bg-danger text-white hover:opacity-90 focus:ring-red-100',
];

$sizes = [
'sm' => 'px-3 py-2 text-sm',
'md' => 'px-5 py-2.5 text-sm',
'lg' => 'px-6 py-3 text-base',
];
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->class([
        $base,
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
    ]) }}
    @disabled($disabled)>
    {{ $slot }}
</button>
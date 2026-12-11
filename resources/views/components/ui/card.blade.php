@props([
'padding' => 'md',
'shadow' => true,
])

@php
$paddings = [
'sm' => 'p-4',
'md' => 'p-6',
'lg' => 'p-8',
];
@endphp

<div {{ $attributes->class([
    'bg-white border border-border rounded-2xl',
    $paddings[$padding] ?? $paddings['md'],
    $shadow ? 'shadow-sm' : '',
]) }}>
    {{ $slot }}
</div>
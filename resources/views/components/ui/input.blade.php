@props([
'label' => null,
'name' => null,
'type' => 'text',
'placeholder' => '',
'value' => null,
'hint' => null,
'required' => false,
'disabled' => false,
])

@php
$inputId = $attributes->get('id', $name);
$error = $name ? $errors->first($name) : null;
$inputValue = $name ? old($name, $value) : $value;
@endphp

<div class="w-full space-y-2">
    @if ($label)
    <label
        for="{{ $inputId }}"
        class="block text-sm font-semibold text-text-main">
        {{ $label }}

        @if ($required)
        <span class="text-danger">*</span>
        @endif
    </label>
    @endif

    <input
        id="{{ $inputId }}"
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ $inputValue }}"
        placeholder="{{ $placeholder }}"
        @required($required)
        @disabled($disabled)
        {{ $attributes->except(['id'])->class([
            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-text-main',
            'placeholder:text-text-muted/70',
            'transition-all duration-200',
            'focus:outline-none focus:ring-4',
            $error
                ? 'border-danger focus:border-danger focus:ring-red-100'
                : 'border-border focus:border-primary focus:ring-soft-mint',
            $disabled ? 'cursor-not-allowed bg-gray-100 opacity-70' : '',
        ]) }} />

    @if ($error)
    <p class="text-xs text-danger">{{ $error }}</p>
    @elseif ($hint)
    <p class="text-xs text-text-muted">{{ $hint }}</p>
    @endif
</div>
@props([
    'variant' => 'neutral',
])

<span {{ $attributes->merge(['class' => 'ui-badge ' . $variant]) }}>
    {{ $slot }}
</span>
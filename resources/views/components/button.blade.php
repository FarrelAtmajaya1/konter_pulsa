@props(['variant' => 'primary', 'type' => 'submit'])

@php
    $map = [
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'danger' => 'btn-danger',
    ];
    $cls = $map[$variant] ?? $map['primary'];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $cls]) }}>
    {{ $slot }}
</button>

@props(['status' => 'info'])

@php
    $classes = match ($status) {
        'success' => 'bg-konter-success/10 text-konter-success border-konter-success/30',
        'pending' => 'bg-konter-warning/10 text-konter-warning border-konter-warning/30',
        'failed' => 'bg-konter-danger/10 text-konter-danger border-konter-danger/30',
        default => 'bg-konter-accent/10 text-konter-primary border-konter-accent/30',
    };
@endphp

<span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-semibold {{ $classes }}">
    {{ $slot }}
</span>

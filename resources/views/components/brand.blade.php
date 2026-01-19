@props([
    'href' => url('/'),
    'size' => 'h-10', // h-8 | h-10 | h-12
])

<a href="{{ $href }}" class="flex items-center gap-3 select-none">
    <img src="{{ asset('logo-konter.png') }}" alt="{{ config('app.name') }}" class="{{ $size }} w-auto"
        loading="lazy" />
    <div class="leading-tight">
        <div class="font-semibold text-[15px] text-konter-text">
            {{ config('app.name') }}
        </div>
        <div class="text-[12px] text-konter-muted">
            Pulsa • Token Listrik
        </div>
    </div>
</a>

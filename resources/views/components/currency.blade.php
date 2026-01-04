@props([
    'amount' => null,
    'showSymbol' => true,
])

@php
    $value = $amount ?? $slot;
    $iconPath = theme_root_path() === 'otex'
        ? theme_asset('assets/img/Saudi_Riyal_Symbol-2_2.svg')
        : null;
@endphp

<span class="inline-flex items-center gap-1 align-middle">
    @if ($iconPath)
        <img src="{{ $iconPath }}" alt="Currency" class="h-4 w-auto">
    @endif
    <span>
        @if (!$iconPath && $showSymbol)
            {{ currency_symbol() }}{{ $value }}
        @else
            {{ $value }}
        @endif
    </span>
</span>

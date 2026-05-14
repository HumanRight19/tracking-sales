@props([
    'route',
    'label',
    'icon',
])

@php
    $active = request()->routeIs($route . '*');
@endphp

<a
    href="{{ route($route) }}"
    class="flex flex-col items-center justify-center gap-1 rounded-2xl py-2 text-xs font-medium transition

    {{ $active
        ? 'bg-primary text-white'
        : 'text-slate-500 dark:text-slate-400'
    }}"
>

    <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-5 w-5" />

    <span>{{ $label }}</span>
</a>
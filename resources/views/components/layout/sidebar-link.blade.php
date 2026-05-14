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
    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition-all duration-200

    {{ $active
        ? 'bg-primary text-white shadow-soft'
        : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'
    }}"
>

    <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-5 w-5" />

    <span>{{ $label }}</span>
</a>
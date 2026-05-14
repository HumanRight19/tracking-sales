@props([
    'variant' => 'primary',
])

@php

$classes = match ($variant) {

    'primary' =>
        'bg-blue-600 text-white hover:bg-blue-700',

    'secondary' =>
        'bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700',

    'success' =>
        'bg-emerald-600 text-white hover:bg-emerald-700',

    'danger' =>
        'bg-red-600 text-white hover:bg-red-700',

    'ghost' =>
        'bg-transparent text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800',

    default =>
        'bg-blue-600 text-white hover:bg-blue-700',
};

@endphp

<button
    {{ $attributes->merge([
        'type' => 'button',
        'class' => "inline-flex items-center justify-center rounded-2xl px-4 py-3 text-sm font-semibold transition-all duration-200 active:scale-95 {$classes}"
    ]) }}
>
    {{ $slot }}
</button>
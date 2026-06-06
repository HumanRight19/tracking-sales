@props([
    'status' => null,
])

@php

$status = strtoupper($status ?? '');

$classes = match ($status) {

    'APPROVED'
        => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',

    'PENDING'
        => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',

    'REVISION'
        => 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400',

    'REJECTED'
        => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',

    default
        => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
};

@endphp

<span
    class="
        inline-flex
        items-center
        rounded-full
        px-3
        py-1
        text-xs
        font-semibold
        {{ $classes }}
    "
>
    {{ $status ?: '-' }}
</span>
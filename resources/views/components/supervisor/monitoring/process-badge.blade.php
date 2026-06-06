@props([
    'status' => null,
])

@php

$status = strtoupper($status ?? '');

$classes = match ($status) {

    'TERJADWAL'
        => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',

    'PROSES'
        => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400',

    'SELESAI'
        => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',

    'JADWAL_ULANG'
        => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',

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
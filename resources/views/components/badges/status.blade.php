@props([
    'status' => 'default',
    'label' => null,
])

@php

$classes = match ($status) {

    'terjadwal' =>
        'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-300',

    'proses' =>
        'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',

    'selesai' =>
        'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300',

    'closing' =>
        'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300',

    'list_merah' =>
        'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300',

    'jadwal_ulang' =>
        'bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-300',

    'pending_approval' =>
        'bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-200',

    'hot' =>
        'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300',

    'warm' =>
        'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',

    'cold' =>
        'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-300',

    'active' =>
        'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300',

    default =>
        'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
};

$displayLabel = $label
    ?? str($status)
        ->replace('_', ' ')
        ->title();

@endphp

<span
    {{ $attributes->merge([
        'class' => "
            inline-flex items-center
            rounded-full
            px-3 py-1
            text-[11px]
            font-semibold
            uppercase
            tracking-wide
            {$classes}
        "
    ]) }}
>
    {{ $displayLabel }}
</span>
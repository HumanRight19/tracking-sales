@props([
    'area',
    'visit',
    'closing',
    'status' => 'high',
])

@php

$statusClass = match($status) {

    'high' => 'bg-red-500',

    'medium' => 'bg-amber-500',

    default => 'bg-blue-500',
};

@endphp

<div
    class="
        rounded-3xl border border-default
        bg-surface p-5 shadow-soft
    "
>

    <div class="flex items-start justify-between gap-4">

        <div>

            <h3 class="text-lg font-bold">
                {{ $area }}
            </h3>

            <p class="mt-1 text-sm text-muted">
                {{ $visit }} kunjungan
            </p>

        </div>

        <div
            class="h-4 w-4 rounded-full {{ $statusClass }}"
        ></div>

    </div>

    <div class="mt-5 flex items-center justify-between">

        <div>

            <p class="text-xs text-muted">
                Closing
            </p>

            <h4 class="mt-1 text-2xl font-bold">
                {{ $closing }}
            </h4>

        </div>

        <div
            class="
                rounded-2xl bg-slate-100
                px-3 py-2 text-sm font-semibold
                dark:bg-slate-800
            "
        >
            Hot Area
        </div>

    </div>

</div>
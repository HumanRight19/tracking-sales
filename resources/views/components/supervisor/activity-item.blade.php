@props([
    'type' => 'info',
])

@php

$dotClasses = match($type) {

    'success' => 'bg-emerald-500',

    'warning' => 'bg-amber-500',

    'danger' => 'bg-red-500',

    'primary' => 'bg-blue-500',

    default => 'bg-slate-400',
};

@endphp

<div class="relative flex gap-4">

    {{-- Timeline --}}
    <div class="flex flex-col items-center">

        {{-- Dot --}}
        <div
            class="h-3 w-3 rounded-full {{ $dotClasses }}"
        ></div>

        {{-- Line --}}
        <div
            class="
                mt-1 h-full w-px
                bg-slate-200 dark:bg-slate-700
            "
        ></div>

    </div>

    {{-- Content --}}
    <div class="flex-1 pb-6">

        <div
            class="
                rounded-2xl border border-default
                bg-surface p-4 shadow-soft
            "
        >

            {{ $slot }}

        </div>

    </div>

</div>
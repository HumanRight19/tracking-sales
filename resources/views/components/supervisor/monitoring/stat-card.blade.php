@props([

    'title',

    'value' => 0,

    'icon' => null,

    'variant' => 'default',
])

@php

$variants = [

    'default' =>
        'border-default',

    'success' =>
        'border-green-200 dark:border-green-800',

    'danger' =>
        'border-red-200 dark:border-red-800',

    'warning' =>
        'border-amber-200 dark:border-amber-800',

    'info' =>
        'border-blue-200 dark:border-blue-800',
];

@endphp

<div
    class="
        rounded-3xl
        border
        bg-surface
        p-5
        shadow-soft
        {{ $variants[$variant] ?? $variants['default'] }}
    "
>

    <div
        class="
            flex
            items-start
            justify-between
        "
    >

        <div>

            <p
                class="
                    text-sm
                    text-muted
                "
            >
                {{ $title }}
            </p>

            <p
                class="
                    mt-2
                    text-3xl
                    font-bold
                "
            >
                {{ number_format($value) }}
            </p>

        </div>

        @if($icon)

            <div
                class="
                    flex
                    h-10
                    w-10
                    items-center
                    justify-center
                    rounded-2xl
                    bg-slate-100
                    dark:bg-slate-800
                "
            >

                <x-dynamic-component
                    :component="$icon"
                    class="h-5 w-5"
                />

            </div>

        @endif

    </div>

</div>
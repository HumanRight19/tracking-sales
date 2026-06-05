@props([
    'title',
    'value' => null,
    'icon',
    'color' => 'blue',
])

@php

    $colorClasses = match ($color) {

        'emerald' => '
            bg-emerald-100 text-emerald-600
            dark:bg-emerald-500/20 dark:text-emerald-300
        ',

        'amber' => '
            bg-amber-100 text-amber-600
            dark:bg-amber-500/20 dark:text-amber-300
        ',

        'red' => '
            bg-red-100 text-red-600
            dark:bg-red-500/20 dark:text-red-300
        ',

        'blue' => '
            bg-blue-100 text-blue-600
            dark:bg-blue-500/20 dark:text-blue-300
        ',

        default => '
            bg-slate-100 text-slate-600
            dark:bg-slate-500/20 dark:text-slate-300
        ',
    };

    /*
    |--------------------------------------------------------------------------
    | Alpine Binding Support
    |--------------------------------------------------------------------------
    */

    $alpineValue = $attributes->get('x-bind:value');

@endphp

<div
    {{
        $attributes->except([
            'x-bind:value',
        ])->merge([

            'class' => '
                rounded-3xl border border-default
                bg-surface p-5 shadow-soft
            '
        ])
    }}
>

    <div class="flex items-start justify-between">

        {{-- Content --}}
        <div>

            <p class="text-sm text-muted">
                {{ $title }}
            </p>

            <h3
                class="mt-3 text-4xl font-bold"

                @if($alpineValue)
                    x-text="{{ $alpineValue }}"
                @endif
            >

                @unless($alpineValue)
                    {{ $value }}
                @endunless

            </h3>

        </div>

        {{-- Icon --}}
        <div
            class="
                flex h-14 w-14 items-center justify-center
                rounded-2xl

                {{ $colorClasses }}
            "
        >

            <x-dynamic-component
                :component="'heroicon-o-' . $icon"
                class="h-7 w-7"
            />

        </div>

    </div>

</div>
@props([

    'sales' => null,

    'company' => null,

    'date' => null,

    'followUp' => null,

    'status' => null,

])

@php

    $alpineSales =
        $attributes->get('x-bind:sales');

    $alpineCompany =
        $attributes->get('x-bind:company');

    $alpineDate =
        $attributes->get('x-bind:date');

    $alpineFollowUp =
        $attributes->get('x-bind:follow-up');

    $alpineStatus =
        $attributes->get('x-bind:status');

@endphp

<div
    {{
        $attributes
            ->except([
                'x-bind:sales',
                'x-bind:company',
                'x-bind:date',
                'x-bind:follow-up',
                'x-bind:status',
            ])
            ->merge([
                'class' => '
                    rounded-3xl
                    border border-default
                    bg-surface
                    p-5
                    shadow-soft
                '
            ])
    }}
>

    <div class="space-y-3">

        <div>

            <h3
                class="font-bold text-lg"

                @if($alpineCompany)
                    x-text="{{ $alpineCompany }}"
                @endif
            >

                @unless($alpineCompany)
                    {{ $company }}
                @endunless

            </h3>

            <p
                class="text-sm text-muted"

                @if($alpineSales)
                    x-text="{{ $alpineSales }}"
                @endif
            >

                @unless($alpineSales)
                    {{ $sales }}
                @endunless

            </p>

        </div>

        <div class="flex items-center justify-between">

            <span
                class="text-xs text-muted"

                @if($alpineDate)
                    x-text="{{ $alpineDate }}"
                @endif
            >

                @unless($alpineDate)
                    {{ $date }}
                @endunless

            </span>

            <span
                class="
                    rounded-full
                    bg-slate-100
                    px-3 py-1
                    text-xs
                    font-medium
                "

                @if($alpineStatus)
                    x-text="{{ $alpineStatus }}"
                @endif
            >

                @unless($alpineStatus)
                    {{ $status }}
                @endunless

            </span>

        </div>

        <div
            class="text-xs text-muted"

            @if($alpineFollowUp)
                x-text="'Follow Up ' + {{ $alpineFollowUp }}"
            @endif
        >

            @unless($alpineFollowUp)
                Follow Up {{ $followUp }}
            @endunless

        </div>

    </div>

</div>
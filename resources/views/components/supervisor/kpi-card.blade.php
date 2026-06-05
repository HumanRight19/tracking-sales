@props([
    'title',
    'icon',
    'trend' => '+0%',
    'trendType' => 'up',
    'description' => null,
])

<div
    class="
        group relative overflow-hidden
        rounded-3xl border border-default
        bg-surface p-6 shadow-soft
        transition duration-300
        hover:-translate-y-1
        hover:shadow-2xl
    "
>

    {{-- Background Blur --}}
    <div
        class="
            absolute -right-10 -top-10
            h-32 w-32 rounded-full
            bg-primary/10 blur-3xl
        "
    ></div>

    {{-- Content --}}
    <div class="relative">

        {{-- Top --}}
        <div class="flex items-start justify-between">

            <div>

                <p class="text-sm font-medium text-muted">
                    {{ $title }}
                </p>

                <h3
                    class="
                        mt-4 text-4xl
                        font-bold tracking-tight
                    "
                >
                    {{ $slot }}
                </h3>

            </div>

            {{-- Icon --}}
            <div
                class="
                    flex h-14 w-14
                    items-center justify-center
                    rounded-2xl
                    bg-primary/10
                    text-primary
                "
            >

                <x-dynamic-component
                    :component="'heroicon-o-' . $icon"
                    class="h-7 w-7"
                />

            </div>

        </div>

        {{-- Bottom --}}
        <div class="mt-6 flex items-center justify-between">

            {{-- Trend --}}
            <div
                class="
                    inline-flex items-center gap-2
                    rounded-full px-3 py-1
                    text-xs font-bold
                "

                @class([

                    'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                        => $trendType === 'up',

                    'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300'
                        => $trendType === 'down',
                ])
            >

                @if($trendType === 'up')

                    <x-heroicon-o-arrow-trending-up class="h-4 w-4" />

                @else

                    <x-heroicon-o-arrow-trending-down class="h-4 w-4" />

                @endif

                {{ $trend }}

            </div>

            {{-- Description --}}
            @if($description)

                <p class="text-xs text-muted">
                    {{ $description }}
                </p>

            @endif

        </div>

    </div>

</div>
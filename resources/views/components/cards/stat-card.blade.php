@props([
    'title',
    'value',
    'icon',
    'color' => 'blue',
])

<div
    class="
        rounded-3xl border border-slate-200
        bg-white p-5 shadow-soft
        dark:border-slate-800 dark:bg-slate-900
    "
>

    <div class="flex items-start justify-between">

        <div>

            <p class="text-sm text-slate-500 dark:text-slate-400">
                {{ $title }}
            </p>

            <h3 class="mt-3 text-3xl font-bold">
                {{ $value }}
            </h3>

        </div>

        <div
            class="
                flex h-14 w-14 items-center justify-center
                rounded-2xl

                @if($color === 'emerald')
                    bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300
                @elseif($color === 'amber')
                    bg-amber-100 text-amber-600 dark:bg-amber-500/20 dark:text-amber-300
                @elseif($color === 'red')
                    bg-red-100 text-red-600 dark:bg-red-500/20 dark:text-red-300
                @else
                    bg-blue-100 text-blue-600 dark:bg-blue-500/20 dark:text-blue-300
                @endif
            "
        >

            <x-dynamic-component
                :component="'heroicon-o-' . $icon"
                class="h-7 w-7"
            />

        </div>

    </div>

</div>
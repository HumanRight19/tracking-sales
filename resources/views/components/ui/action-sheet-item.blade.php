@props([
    'icon',
    'danger' => false,
])

<button
    {{ $attributes->merge([
        'type' => 'button',
        'class' => '
            flex w-full items-center gap-4
            rounded-2xl px-4 py-4
            text-left
            transition-all
            hover:bg-slate-100
            dark:hover:bg-slate-800
        '
    ]) }}
>

    {{-- Icon --}}
    <div
        class="
            flex h-12 w-12 items-center justify-center
            rounded-2xl
            {{ $danger
                ? 'bg-red-100 text-red-600 dark:bg-red-500/20 dark:text-red-300'
                : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200'
            }}
        "
    >

        <x-dynamic-component
            :component="'heroicon-o-' . $icon"
            class="h-6 w-6"
        />

    </div>

    {{-- Content --}}
    <div class="flex-1">

        <p
            class="
                text-sm font-semibold
                {{ $danger
                    ? 'text-red-600 dark:text-red-300'
                    : 'text-slate-800 dark:text-slate-100'
                }}
            "
        >
            {{ $slot }}
        </p>

        @isset($description)

            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                {{ $description }}
            </p>

        @endisset

    </div>

</button>
@props([
    'title',
    'value',
    'growth' => null,
    'icon' => 'chart-bar',
])

<div
    class="
        rounded-3xl border border-default
        bg-surface p-5 shadow-soft
    "
>

    <div class="flex items-start justify-between gap-4">

        <div>

            <p class="text-sm text-muted">
                {{ $title }}
            </p>

            <h3 class="mt-3 text-4xl font-bold">
                {{ $value }}
            </h3>

            @if($growth)

                <p class="mt-2 text-sm text-emerald-500">
                    {{ $growth }}
                </p>

            @endif

        </div>

        <div
            class="
                flex h-14 w-14 items-center justify-center
                rounded-2xl bg-slate-100
                dark:bg-slate-800
            "
        >

            <x-dynamic-component
                :component="'heroicon-o-' . $icon"
                class="h-7 w-7"
            />

        </div>

    </div>

</div>
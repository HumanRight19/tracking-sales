@props([
    'title',
    'description' => null,
])

<div
    class="
        rounded-3xl border border-slate-200
        bg-white p-5 shadow-soft
        dark:border-slate-800 dark:bg-slate-900
    "
>

    <div class="mb-5">

        <h2 class="text-lg font-bold">
            {{ $title }}
        </h2>

        @if($description)

            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                {{ $description }}
            </p>

        @endif

    </div>

    {{ $slot }}

</div>
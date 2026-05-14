@props([
    'title',
    'description' => null,
    'icon' => 'inbox',
])

<div
    {{ $attributes->merge([
        'class' => '
            flex flex-col items-center justify-center
            rounded-3xl
            border border-dashed border-slate-300
            bg-white
            px-6 py-12
            text-center
            dark:border-slate-700
            dark:bg-slate-900
        '
    ]) }}
>

    {{-- Icon --}}
    <div
        class="
            flex h-20 w-20 items-center justify-center
            rounded-full
            bg-slate-100
            dark:bg-slate-800
        "
    >

        <x-dynamic-component
            :component="'heroicon-o-' . $icon"
            class="h-10 w-10 text-slate-400"
        />

    </div>

    {{-- Title --}}
    <h3 class="mt-5 text-lg font-bold text-slate-800 dark:text-slate-100">
        {{ $title }}
    </h3>

    {{-- Description --}}
    @if($description)

        <p class="mt-2 max-w-sm text-sm leading-relaxed text-slate-500 dark:text-slate-400">
            {{ $description }}
        </p>

    @endif

    {{-- Action --}}
    @if(trim($slot))

        <div class="mt-6">
            {{ $slot }}
        </div>

    @endif

</div>
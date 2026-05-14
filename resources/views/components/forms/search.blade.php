@props([
    'placeholder' => 'Cari...',
])

<div class="relative">

    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">

        <x-heroicon-o-magnifying-glass class="h-5 w-5 text-slate-400" />

    </div>

    <input
        type="text"

        placeholder="{{ $placeholder }}"

        {{ $attributes->merge([
            'class' => '
                w-full rounded-2xl border border-slate-200
                bg-white py-3 pl-12 pr-4 text-sm
                shadow-sm
                transition-all
                focus:border-blue-500
                focus:outline-none
                focus:ring-4
                focus:ring-blue-500/10
                dark:border-slate-800
                dark:bg-slate-900
            '
        ]) }}
    />

</div>
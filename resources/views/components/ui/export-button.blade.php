<div
    x-data="{ open: false }"
    class="relative"
>

    {{-- Button --}}
    <button
        x-on:click="open = !open"
        class="
            inline-flex items-center gap-3
            rounded-2xl border border-default
            bg-surface px-5 py-3
            text-sm font-semibold
            shadow-soft transition
            hover:scale-[1.02]
        "
    >

        <x-heroicon-o-arrow-down-tray class="h-5 w-5" />

        Export

        <x-heroicon-o-chevron-down class="h-4 w-4" />

    </button>

    {{-- Dropdown --}}
    <div
        x-show="open"
        x-transition
        x-on:click.outside="open = false"

        class="
            absolute right-0 top-full z-50 mt-3
            w-56 overflow-hidden rounded-3xl
            border border-default
            bg-surface shadow-2xl
        "
    >

        <a
            href="{{ $excel ?? '#' }}"
            class="
                flex items-center gap-3
                px-5 py-4 text-sm
                transition hover:bg-slate-100
                dark:hover:bg-slate-800
            "
        >

            <x-heroicon-o-table-cells class="h-5 w-5" />

            Export Excel

        </a>

        <a
            href="{{ $pdf ?? '#' }}"
            class="
                flex items-center gap-3
                px-5 py-4 text-sm
                transition hover:bg-slate-100
                dark:hover:bg-slate-800
            "
        >

            <x-heroicon-o-document-text class="h-5 w-5" />

            Export PDF

        </a>

    </div>

</div>
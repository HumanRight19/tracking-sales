<div class="w-full min-w-0 overflow-hidden rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition-all hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">

    {{-- Header --}}
    <div class="flex items-start justify-between gap-3 min-w-0">

        <div class="min-w-0 flex-1">

            <h3 class="truncate text-base font-bold">
                PT Maju Bersama
            </h3>

            <p class="mt-1 truncate text-sm text-slate-500">
                Follow Up Kredit Produktif
            </p>

        </div>

        <x-badges.status
            status="active"
            label="Active"
        />

    </div>

    {{-- Body --}}
    <div class="mt-5 space-y-4">

        <div class="grid grid-cols-2 gap-3">

            <div class="rounded-2xl bg-slate-100 p-3 dark:bg-slate-800">

                <p class="text-xs text-slate-500">
                    Follow Up
                </p>

                <h4 class="mt-1 font-bold">
                    FU 1
                </h4>

            </div>

            <div class="rounded-2xl bg-slate-100 p-3 dark:bg-slate-800">

                <p class="text-xs text-slate-500">
                    Last Visit
                </p>

                <h4 class="mt-1 font-bold">
                    12 Mei
                </h4>

            </div>

        </div>

        {{-- Chain --}}
        <div>

            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                Progress Follow Up
            </p>

            <div class="flex flex-wrap items-center gap-2">

                <div class="rounded-full bg-blue-600 px-3 py-1 text-xs font-semibold text-white">
                    Initial
                </div>

                <div class="h-1 w-5 rounded-full bg-blue-300"></div>

                <div class="rounded-full bg-amber-500 px-3 py-1 text-xs font-semibold text-white">
                    FU1
                </div>

            </div>

        </div>

    </div>

    {{-- Footer --}}
    <div class="mt-5 flex items-center gap-3 min-w-0">

        <x-ui.button
            class="min-w-0 flex-1"
            x-on:click="$dispatch('toast', {
                type: 'info',
                message: 'Buka form RKH'
            })"
        >
            Buat RKH
        </x-ui.button>

        <button
            x-on:click="$dispatch('open-sheet', 'daprok-action')"
            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 transition hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700"
        >

            <x-heroicon-o-ellipsis-horizontal class="h-5 w-5" />

        </button>

    </div>

</div>
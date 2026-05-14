<div
    x-on:click="$dispatch('open-fullscreen', 'approval-detail')"
    class="
        rounded-3xl border border-slate-200
        bg-white p-5 shadow-soft
        transition hover:-translate-y-1 hover:shadow-xl
        dark:border-slate-800 dark:bg-slate-900
    "
>

    {{-- Header --}}
    <div class="flex items-start justify-between gap-4">

        <div>

            <div class="flex items-center gap-2">

                <h3 class="text-lg font-bold">
                    PT Maju Bersama
                </h3>

                <x-badges.status
                    status="pending_approval"
                />

            </div>

            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Sales: Aldo Andra
            </p>

        </div>

        <div
            class="
                rounded-2xl bg-amber-100
                px-3 py-2 text-xs font-semibold
                text-amber-700
                dark:bg-amber-500/20 dark:text-amber-300
            "
        >
            3 RKH Hari Ini
        </div>

    </div>

    {{-- Body --}}
    <div class="mt-5 grid gap-4 lg:grid-cols-3">

        {{-- Tanggal --}}
        <div
            class="
                rounded-2xl bg-slate-100 p-4
                dark:bg-slate-800
            "
        >

            <p class="text-xs text-slate-500">
                Tanggal Visit
            </p>

            <h4 class="mt-2 font-bold">
                Jumat, 15 Mei 2026
            </h4>

            <p class="mt-1 text-sm text-slate-500">
                10:00 WIB
            </p>

        </div>

        {{-- Tujuan --}}
        <div
            class="
                rounded-2xl bg-slate-100 p-4
                dark:bg-slate-800
            "
        >

            <p class="text-xs text-slate-500">
                Tujuan Visit
            </p>

            <h4 class="mt-2 font-bold">
                Follow Up Pipeline
            </h4>

            <p class="mt-1 text-sm text-slate-500">
                Estimasi 4 prospek
            </p>

        </div>

        {{-- Follow Up --}}
        <div
            class="
                rounded-2xl bg-slate-100 p-4
                dark:bg-slate-800
            "
        >

            <p class="text-xs text-slate-500">
                Follow Up Level
            </p>

            <h4 class="mt-2 font-bold">
                FU 1
            </h4>

            <p class="mt-1 text-sm text-slate-500">
                Source: Pipeline
            </p>

        </div>

    </div>

    {{-- Footer --}}
    <div class="mt-5 flex flex-wrap items-center justify-end gap-3">

        {{-- Detail --}}
        <x-ui.button
            variant="secondary"
            size="sm"
        >
            Detail
        </x-ui.button>

        {{-- Revisi --}}
        <x-ui.button
            variant="warning"
            size="sm"

            x-on:click="
                window.dispatchEvent(
                    new CustomEvent(
                        'open-sheet',
                        {
                            detail: 'revision-sheet'
                        }
                    )
                )
            "
        >
            Revisi
        </x-ui.button>

        {{-- Reject --}}
        <x-ui.button
            variant="danger"
            size="sm"
        >
            Tolak
        </x-ui.button>

        {{-- ACC --}}
        <x-ui.button
            variant="success"
            size="sm"
        >
            ACC
        </x-ui.button>

    </div>

</div>
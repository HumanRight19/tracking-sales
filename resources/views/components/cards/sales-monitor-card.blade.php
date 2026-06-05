<div
    class="
        rounded-3xl border border-slate-200
        bg-white p-5 shadow-soft
        transition hover:-translate-y-1 hover:shadow-xl
        dark:border-slate-800 dark:bg-slate-900
    "
>

    {{-- Header --}}
    <div class="flex items-start justify-between gap-4">

        <div class="min-w-0">

            <h3
                class="
                    truncate
                    font-semibold
                "

                x-text="item.sales_name"
            ></h3>

            <p
                class="
                    truncate
                    text-sm text-slate-500
                    dark:text-slate-400
                "

                x-text="item.daprok_name"
            ></p>

        </div>

        <span
            class="
                inline-flex items-center
                rounded-xl px-3 py-1
                text-xs font-semibold
            "

            :class="
                item.validated
                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                    : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300'
            "

            x-text="
                item.validated
                    ? 'Validated'
                    : 'Pending'
            "
        ></span>

    </div>

    {{-- Metrics --}}
    <div class="mt-5 grid grid-cols-2 gap-3">

        <div
            class="
                rounded-2xl bg-slate-100 p-3
                dark:bg-slate-800
            "
        >

            <p class="text-xs text-slate-500">
                Prospek
            </p>

            <h4
                class="mt-1 text-lg font-bold"
                x-text="
                    Number(
                        item.prospek ?? 0
                    ).toLocaleString()
                "
            ></h4>

        </div>

        <div
            class="
                rounded-2xl bg-slate-100 p-3
                dark:bg-slate-800
            "
        >

            <p class="text-xs text-slate-500">
                Booking
            </p>

            <h4
                class="mt-1 text-lg font-bold"
                x-text="
                    'Rp ' +
                    Number(
                        item.booking ?? 0
                    ).toLocaleString('id-ID')
                "
            ></h4>

        </div>

    </div>

    {{-- Footer --}}
    <div
        class="
            mt-5 rounded-2xl
            bg-slate-100 px-4 py-3
            dark:bg-slate-800
        "
    >

        <div class="space-y-2 text-sm">

            <div
                class="
                    flex justify-between
                    gap-3
                "
            >

                <span class="text-slate-500">
                    Visited
                </span>

                <span
                    class="font-medium"
                    x-text="item.visited_at"
                ></span>

            </div>

            <div
                class="
                    flex justify-between
                    gap-3
                "
            >

                <span class="text-slate-500">
                    Submitted
                </span>

                <span
                    class="font-medium"
                    x-text="item.submitted_at"
                ></span>

            </div>

        </div>

    </div>

</div>
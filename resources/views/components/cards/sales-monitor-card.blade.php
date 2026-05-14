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

        <div class="flex items-center gap-4">

            {{-- Avatar --}}
            <div
                class="
                    flex h-14 w-14 items-center justify-center
                    rounded-2xl
                    bg-blue-100
                    text-lg font-bold text-blue-700
                    dark:bg-blue-500/20 dark:text-blue-300
                "
            >
                A
            </div>

            <div>

                <h3 class="font-semibold">
                    Aldo
                </h3>

                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Staf Pemasar
                </p>

            </div>

        </div>

        {{-- Status --}}
        <x-badges.status status="proses" />

    </div>

    {{-- Stats --}}
    <div class="mt-5 grid grid-cols-3 gap-3">

        <div
            class="
                rounded-2xl bg-slate-100 p-3
                dark:bg-slate-800
            "
        >

            <p class="text-xs text-slate-500">
                Visit
            </p>

            <h4 class="mt-1 text-lg font-bold">
                12
            </h4>

        </div>

        <div
            class="
                rounded-2xl bg-slate-100 p-3
                dark:bg-slate-800
            "
        >

            <p class="text-xs text-slate-500">
                Closing
            </p>

            <h4 class="mt-1 text-lg font-bold">
                4
            </h4>

        </div>

        <div
            class="
                rounded-2xl bg-slate-100 p-3
                dark:bg-slate-800
            "
        >

            <p class="text-xs text-slate-500">
                Pending
            </p>

            <h4 class="mt-1 text-lg font-bold">
                3
            </h4>

        </div>

    </div>

    {{-- Footer --}}
    <div
        class="
            mt-5 flex items-center justify-between
            rounded-2xl
            bg-slate-100 px-4 py-3
            dark:bg-slate-800
        "
    >

        <div>

            <p class="text-xs text-slate-500">
                Last Activity
            </p>

            <p class="text-sm font-medium">
                5 menit lalu
            </p>

        </div>

        <button
            class="
                rounded-xl bg-blue-600 px-4 py-2
                text-sm font-semibold text-white
                transition hover:bg-blue-700
            "
        >
            Detail
        </button>

    </div>

</div>
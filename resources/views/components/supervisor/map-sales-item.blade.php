<div
    class="
        flex items-center gap-4
        px-5 py-4
        transition hover:bg-slate-50
        dark:hover:bg-slate-900
    "
>

    {{-- Avatar --}}
    <div
        class="
            relative flex h-14 w-14
            items-center justify-center
            rounded-2xl bg-slate-200
            dark:bg-slate-800
        "
    >

        <x-heroicon-o-user class="h-6 w-6" />

        <div
            class="
                absolute -right-1 -top-1
                h-4 w-4 rounded-full
                border-2 border-white
                bg-emerald-500
            "
        ></div>

    </div>

    {{-- Info --}}
    <div class="min-w-0 flex-1">

        <h3 class="truncate font-semibold">
            Aldo
        </h3>

        <p class="truncate text-sm text-muted">
            PT Maju Bersama
        </p>

        <div class="mt-2 flex items-center gap-2">

            <x-badges.status status="proses" />

        </div>

    </div>

</div>
<div
    class="
        grid grid-cols-12 gap-4
        px-6 py-5
        transition hover:bg-slate-50
        dark:hover:bg-slate-900
    "
>

    {{-- Sales --}}
    <div class="col-span-2">

        <h3 class="font-semibold">
            Aldo
        </h3>

        <p class="mt-1 text-sm text-muted">
            SRO Produktif
        </p>

    </div>

    {{-- Instansi --}}
    <div class="col-span-3">

        <h3 class="font-semibold">
            PT Maju Bersama
        </h3>

        <p class="mt-1 text-sm text-muted">
            FU 1
        </p>

    </div>

    {{-- Status --}}
    <div class="col-span-2">

        <x-badges.status status="proses" />

    </div>

    {{-- GPS --}}
    <div class="col-span-2">

        <div class="flex items-center gap-2">

            <div class="h-2.5 w-2.5 rounded-full bg-emerald-500"></div>

            <p class="text-sm font-medium">
                Valid
            </p>

        </div>

    </div>

    {{-- Last Update --}}
    <div class="col-span-2">

        <p class="font-medium">
            2 menit lalu
        </p>

    </div>

    {{-- Action --}}
    <div class="col-span-1 flex justify-end">

        <button
            class="
                flex h-11 w-11 items-center justify-center
                rounded-2xl bg-slate-100
                transition hover:bg-slate-200
                dark:bg-slate-800
                dark:hover:bg-slate-700
            "
        >

            <x-heroicon-o-eye class="h-5 w-5" />

        </button>

    </div>

</div>
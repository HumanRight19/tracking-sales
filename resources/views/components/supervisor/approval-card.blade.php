<div
    x-data="{ openRevision: false }"

    class="
        rounded-3xl
        border border-default
        bg-surface
        p-6
        shadow-soft
        transition
        hover:-translate-y-1
    "
>

    <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

        {{-- ===================================================== --}}
        {{-- Left --}}
        {{-- ===================================================== --}}

        <div class="space-y-4">

            {{-- Header --}}
            <div class="flex items-center gap-3">

                <div
                    class="
                        flex h-12 w-12 items-center justify-center
                        rounded-2xl
                        bg-blue-100
                        text-blue-700
                        dark:bg-blue-500/20
                        dark:text-blue-300
                    "
                >

                    <x-heroicon-o-user class="h-6 w-6" />

                </div>

                <div>

                    <h3 class="text-lg font-semibold">
                        PT Maju Jaya Abadi
                    </h3>

                    <p class="text-sm text-muted">
                        Sales: Aldo Andra
                    </p>

                </div>

            </div>

            {{-- Metadata --}}
            <div class="grid gap-3 lg:grid-cols-4">

                <div>

                    <p class="text-xs text-muted">
                        Tanggal
                    </p>

                    <p class="mt-1 text-sm font-medium">
                        14 Mei 2026
                    </p>

                </div>

                <div>

                    <p class="text-xs text-muted">
                        Jam
                    </p>

                    <p class="mt-1 text-sm font-medium">
                        10:00 WIB
                    </p>

                </div>

                <div>

                    <p class="text-xs text-muted">
                        Tujuan Visit
                    </p>

                    <p class="mt-1 text-sm font-medium">
                        Follow Up
                    </p>

                </div>

                <div>

                    <p class="text-xs text-muted">
                        Total RKH Hari Ini
                    </p>

                    <p class="mt-1 text-sm font-medium">
                        4 Jadwal
                    </p>

                </div>

            </div>

            {{-- Notes --}}
            <div
                class="
                    rounded-2xl
                    bg-slate-100
                    p-4
                    dark:bg-slate-800
                "
            >

                <p class="text-sm text-muted">
                    Target Output
                </p>

                <p class="mt-2 text-sm">
                    Penawaran produk kredit produktif
                    dan validasi kebutuhan nasabah.
                </p>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- Right --}}
        {{-- ===================================================== --}}

        <div class="flex flex-wrap items-center gap-3 lg:w-[320px] lg:justify-end">

            {{-- Approve --}}
            <button
                class="
                    rounded-2xl
                    bg-emerald-500
                    px-5 py-3
                    text-sm font-semibold text-white
                    transition
                    hover:scale-[1.02]
                "
            >
                ACC
            </button>

            {{-- Revisi --}}
            <button

                x-on:click="openRevision = true"

                class="
                    rounded-2xl
                    bg-amber-500
                    px-5 py-3
                    text-sm font-semibold text-white
                    transition
                    hover:scale-[1.02]
                "
            >
                Revisi
            </button>

            {{-- Reject --}}
            <button
                class="
                    rounded-2xl
                    bg-red-500
                    px-5 py-3
                    text-sm font-semibold text-white
                    transition
                    hover:scale-[1.02]
                "
            >
                Tolak
            </button>

        </div>

    </div>

    {{-- ===================================================== --}}
    {{-- Revision Form --}}
    {{-- ===================================================== --}}

    <div
        x-show="openRevision"
        x-transition
        x-cloak
        class="mt-6 border-t border-default pt-6"
    >

        <label class="text-sm font-semibold">
            Alasan Revisi
        </label>

        <textarea

            rows="4"

            class="
                mt-3 w-full
                rounded-2xl
                border border-default
                bg-surface
                p-4
                text-sm
                focus:outline-none
            "

            placeholder="Masukkan alasan revisi..."
        ></textarea>

        <div class="mt-4 flex justify-end gap-3">

            <button

                x-on:click="openRevision = false"

                class="
                    rounded-2xl
                    border border-default
                    px-5 py-3
                    text-sm font-medium
                "
            >
                Batal
            </button>

            <button
                class="
                    rounded-2xl
                    bg-primary
                    px-5 py-3
                    text-sm font-semibold text-white
                "
            >
                Submit Revisi
            </button>

        </div>

    </div>

</div>
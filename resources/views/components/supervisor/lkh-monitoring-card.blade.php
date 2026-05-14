<div
    x-data="{ openDetail: false }"

    class="
        rounded-3xl
        border border-default
        bg-surface
        p-6
        shadow-soft
    "
>

    {{-- ===================================================== --}}
    {{-- Top --}}
    {{-- ===================================================== --}}

    <div class="flex flex-col gap-5 lg:flex-row lg:justify-between">

        {{-- Left --}}
        <div class="space-y-4">

            {{-- Header --}}
            <div class="flex items-center gap-4">

                <div
                    class="
                        flex h-14 w-14 items-center justify-center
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
            <div class="grid gap-4 lg:grid-cols-4">

                <div>

                    <p class="text-xs text-muted">
                        Waktu Upload
                    </p>

                    <p class="mt-1 text-sm font-medium">
                        13 Mei 2026 — 10:22
                    </p>

                </div>

                <div>

                    <p class="text-xs text-muted">
                        Outcome
                    </p>

                    <p class="mt-1">
                        <x-badges.status status="closing" />
                    </p>

                </div>

                <div>

                    <p class="text-xs text-muted">
                        Kategori
                    </p>

                    <p class="mt-1 text-sm font-medium">
                        Hot
                    </p>

                </div>

                <div>

                    <p class="text-xs text-muted">
                        Follow Up
                    </p>

                    <p class="mt-1 text-sm font-medium">
                        Level 1
                    </p>

                </div>

            </div>

        </div>

        {{-- Right --}}
        <div class="flex flex-wrap gap-3">

            {{-- GPS --}}
            <div
                class="
                    rounded-2xl
                    bg-emerald-100
                    px-4 py-3
                    text-sm font-semibold
                    text-emerald-700
                    dark:bg-emerald-500/20
                    dark:text-emerald-300
                "
            >
                GPS Valid
            </div>

            {{-- Distance --}}
            <div
                class="
                    rounded-2xl
                    bg-blue-100
                    px-4 py-3
                    text-sm font-semibold
                    text-blue-700
                    dark:bg-blue-500/20
                    dark:text-blue-300
                "
            >
                21 Meter
            </div>

            {{-- Audit --}}
            <button
                class="
                    rounded-2xl
                    bg-red-500
                    px-5 py-3
                    text-sm font-semibold text-white
                "
            >
                Flag Audit
            </button>

            {{-- Detail --}}
            <button

                x-on:click="openDetail = !openDetail"

                class="
                    rounded-2xl
                    border border-default
                    px-5 py-3
                    text-sm font-semibold
                "
            >
                Detail
            </button>

        </div>

    </div>

    {{-- ===================================================== --}}
    {{-- Detail --}}
    {{-- ===================================================== --}}

    <div
        x-show="openDetail"
        x-transition
        x-cloak
        class="mt-6 border-t border-default pt-6"
    >

        <div class="grid gap-6 lg:grid-cols-2">

            {{-- ===================================================== --}}
            {{-- Left --}}
            {{-- ===================================================== --}}

            <div class="space-y-5">

                {{-- Hasil --}}
                <div>

                    <p class="text-sm font-semibold">
                        Hasil Kunjungan
                    </p>

                    <div
                        class="
                            mt-3 rounded-2xl
                            bg-slate-100
                            p-4
                            dark:bg-slate-800
                        "
                    >

                        <p class="text-sm leading-relaxed">
                            Nasabah tertarik melanjutkan
                            proses kredit produktif dan
                            meminta simulasi tambahan.
                        </p>

                    </div>

                </div>

                {{-- Timeline --}}
                <div>

                    <p class="text-sm font-semibold">
                        Timeline Follow Up
                    </p>

                    <div class="mt-4 flex flex-wrap gap-3">

                        <div
                            class="
                                rounded-full
                                bg-blue-100
                                px-4 py-2
                                text-xs font-semibold
                                text-blue-700
                            "
                        >
                            Initial
                        </div>

                        <div
                            class="
                                rounded-full
                                bg-amber-100
                                px-4 py-2
                                text-xs font-semibold
                                text-amber-700
                            "
                        >
                            FU 1
                        </div>

                        <div
                            class="
                                rounded-full
                                bg-emerald-100
                                px-4 py-2
                                text-xs font-semibold
                                text-emerald-700
                            "
                        >
                            Closing
                        </div>

                    </div>

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- Right --}}
            {{-- ===================================================== --}}

            <div class="space-y-5">

                {{-- Photo --}}
                <div>

                    <p class="text-sm font-semibold">
                        Bukti Kunjungan
                    </p>

                    <div
                        class="
                            mt-3 overflow-hidden
                            rounded-3xl
                            border border-default
                        "
                    >

                        <img
                            src="https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?q=80&w=1200"
                            alt="Proof"
                            class="h-72 w-full object-cover"
                        >

                    </div>

                </div>

                {{-- GPS Info --}}
                <div
                    class="
                        rounded-2xl
                        bg-slate-100
                        p-5
                        dark:bg-slate-800
                    "
                >

                    <div class="grid gap-4 lg:grid-cols-2">

                        <div>

                            <p class="text-xs text-muted">
                                Akurasi GPS
                            </p>

                            <p class="mt-1 text-sm font-semibold">
                                8 Meter
                            </p>

                        </div>

                        <div>

                            <p class="text-xs text-muted">
                                Jarak Target
                            </p>

                            <p class="mt-1 text-sm font-semibold">
                                21 Meter
                            </p>

                        </div>

                        <div>

                            <p class="text-xs text-muted">
                                Latitude
                            </p>

                            <p class="mt-1 text-sm font-semibold">
                                -7.5603
                            </p>

                        </div>

                        <div>

                            <p class="text-xs text-muted">
                                Longitude
                            </p>

                            <p class="mt-1 text-sm font-semibold">
                                110.8267
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
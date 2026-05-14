<x-modals.fullscreen
    name="rkh-detail"
>

    {{-- Header --}}
    <x-slot:title>
        Detail RKH
    </x-slot:title>

    <x-slot:description>
        Lifecycle dan histori approval
    </x-slot:description>

    <div class="space-y-6">

        {{-- Approval Status --}}
        <div
            class="
                rounded-3xl
                border border-slate-200
                bg-white
                p-5
                shadow-soft
                dark:border-slate-800
                dark:bg-slate-900
            "
        >

            <div class="flex items-start justify-between gap-4">

                <div>

                    <p
                        class="
                            text-xs uppercase tracking-wide
                            text-slate-500
                        "
                    >
                        Approval Status
                    </p>

                    <h3 class="mt-2 text-lg font-bold">
                        Menunggu Persetujuan
                    </h3>

                </div>

                <x-badges.status
                    status="pending_approval"
                />

            </div>

            {{-- Supervisor Note --}}
            <div
                class="
                    mt-5 rounded-2xl
                    bg-slate-100
                    p-4
                    dark:bg-slate-800
                "
            >

                <p
                    class="
                        text-xs text-slate-500
                    "
                >
                    Catatan Supervisor
                </p>

                <p
                    class="
                        mt-2 text-sm
                        text-slate-700
                        dark:text-slate-300
                    "
                >
                    Pastikan target prospek diperjelas.
                </p>

            </div>

        </div>

        {{-- Schedule Info --}}
        <x-forms.section
            title="Informasi Jadwal"
            description="Detail planning kunjungan"
        >

            <div class="grid grid-cols-2 gap-3">

                <div
                    class="
                        rounded-2xl
                        bg-slate-100
                        p-4
                        dark:bg-slate-800
                    "
                >

                    <p class="text-xs text-slate-500">
                        Tanggal
                    </p>

                    <h3 class="mt-2 text-sm font-bold">
                        15 Mei 2026
                    </h3>

                </div>

                <div
                    class="
                        rounded-2xl
                        bg-slate-100
                        p-4
                        dark:bg-slate-800
                    "
                >

                    <p class="text-xs text-slate-500">
                        Jam
                    </p>

                    <h3 class="mt-2 text-sm font-bold">
                        10:30 WIB
                    </h3>

                </div>

            </div>

        </x-forms.section>

        {{-- Target --}}
        <x-forms.section
            title="Target Visit"
            description="Tujuan dan output"
        >

            <div
                class="
                    rounded-2xl
                    border border-dashed border-slate-200
                    p-5
                    dark:border-slate-700
                "
            >

                <p
                    class="
                        text-sm text-slate-700
                        dark:text-slate-300
                    "
                >
                    Follow up calon nasabah prioritas.
                </p>

            </div>

        </x-forms.section>

        {{-- Timeline --}}
        <x-forms.section
            title="Timeline Aktivitas"
            description="Histori lifecycle RKH"
        >

            <div class="space-y-5">

                <x-timeline.item
                    title="RKH Dibuat"
                    time="13 Mei 2026 • 08:30"
                    status="terjadwal"
                >
                    Sales membuat planning kunjungan.
                </x-timeline.item>

                <x-timeline.item
                    title="Menunggu Approval"
                    time="13 Mei 2026 • 08:35"
                    status="pending_approval"
                >
                    Supervisor belum memberikan ACC.
                </x-timeline.item>

            </div>

        </x-forms.section>

        {{-- Reschedule --}}
        <x-forms.section
            title="Reschedule"
            description="Ajukan perubahan jadwal"
        >

            <button

                x-on:click="
                    $dispatch(
                        'open-sheet',
                        'reschedule-rkh-sheet'
                    )
                "

                class="
                    flex w-full items-center justify-center gap-2
                    rounded-2xl
                    bg-orange-500
                    px-4 py-4
                    text-sm font-semibold text-white
                "
            >

                <x-heroicon-o-calendar-days
                    class="h-5 w-5"
                />

                Reschedule Jadwal

            </button>

        </x-forms.section>

    </div>

</x-modals.fullscreen>
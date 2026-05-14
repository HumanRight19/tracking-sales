<x-app-layout>

    <div class="space-y-6 p-4 lg:p-6">

        {{-- Header --}}
        <x-ui.section-header
            title="LKH"
            description="Eksekusi kegiatan lapangan"
        />

        {{-- GPS Status --}}
        <div
            class="
                rounded-3xl
                border border-emerald-200
                bg-emerald-50
                p-5
                dark:border-emerald-500/20
                dark:bg-emerald-500/10
            "
        >

            <div class="flex items-start gap-4">

                <div
                    class="
                        flex h-12 w-12 items-center justify-center
                        rounded-2xl
                        bg-emerald-500
                        text-white
                    "
                >

                    <x-heroicon-o-map-pin
                        class="h-6 w-6"
                    />

                </div>

                <div>

                    <h3
                        class="
                            text-sm font-bold
                            text-emerald-700
                            dark:text-emerald-300
                        "
                    >
                        GPS Aktif
                    </h3>

                    <p
                        class="
                            mt-1 text-sm
                            text-emerald-600
                            dark:text-emerald-400
                        "
                    >
                        Akurasi lokasi 8 meter
                    </p>

                </div>

            </div>

        </div>

        {{-- Filter --}}
        <div class="flex gap-3 overflow-x-auto pb-1">

            <x-buttons.filter-chip active>
                Semua
            </x-buttons.filter-chip>

            <x-buttons.filter-chip>
                Hari Ini
            </x-buttons.filter-chip>

            <x-buttons.filter-chip>
                Proses
            </x-buttons.filter-chip>

            <x-buttons.filter-chip>
                Follow Up
            </x-buttons.filter-chip>

            <x-buttons.filter-chip>
                Closing
            </x-buttons.filter-chip>

        </div>

        {{-- List --}}
        <div class="space-y-4">

            <x-cards.lkh-card />

            <x-cards.lkh-card />

            <x-cards.lkh-card />

        </div>

    </div>

    {{-- Stepper --}}
    <x-sales.lkh.lkh-stepper />

</x-app-layout>
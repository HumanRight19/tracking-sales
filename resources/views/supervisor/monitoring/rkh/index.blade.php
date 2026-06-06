<x-supervisor-layout>

    <div class="space-y-6">

        {{-- ===================================================== --}}
        {{-- PAGE HEADER --}}
        {{-- ===================================================== --}}

        <div
            class="
                flex flex-col gap-4
                lg:flex-row
                lg:items-center
                lg:justify-between
            "
        >

            <div>

                <h1
                    class="
                        text-3xl
                        font-bold
                    "
                >
                    Monitoring RKH
                </h1>

                <p
                    class="
                        mt-1
                        text-muted
                    "
                >
                    Monitoring seluruh aktivitas Rencana Kunjungan Harian sales.
                </p>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- STATISTICS --}}
        {{-- ===================================================== --}}

        <x-supervisor.monitoring.statistics-cards
            :statistics="$statistics"
        />

        {{-- ===================================================== --}}
        {{-- FILTER TOOLBAR --}}
        {{-- ===================================================== --}}

        <x-supervisor.monitoring.filter-toolbar
            :sales="$sales"
        />

        <div
            class="
                grid
                gap-6
                xl:grid-cols-12
            "
        >

            <div
                class="
                    xl:col-span-8
                "
            >

                <x-supervisor.monitoring.rkh-table
                    :monitorings="$monitorings"
                />

            </div>

            <div
                class="
                    space-y-6
                    xl:col-span-4
                "
            >

                <x-supervisor.monitoring.monitoring-detail-card
                    :monitoring="$selectedMonitoring"
                />

                <x-supervisor.monitoring.timeline-card
                    :timeline="$timeline"
                />

            </div>

        </div>

    </div>

</x-supervisor-layout>
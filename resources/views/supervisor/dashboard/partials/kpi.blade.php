<div class="grid gap-5 md:grid-cols-2 2xl:grid-cols-4">

    {{-- LOADING SKELETON --}}
    <template x-if="loading.kpi">

        <div class="contents">

            <template x-for="i in 4" :key="i">

                <div
                    class="
                        h-40 rounded-3xl
                        border border-default
                        bg-slate-200
                        animate-pulse
                        dark:bg-slate-800
                    "
                ></div>

            </template>

        </div>

    </template>

    {{-- CONTENT --}}
    <template x-if="!loading.kpi">

        <div class="contents">

            {{-- Total RKH --}}
            <x-supervisor.kpi-card
                title="Total RKH"
                icon="clipboard-document-list"
                trend="+12%"
                trendType="up"
                description="aktivitas sales"
            >

                <span
                    x-text="kpi.total_rkh ?? 0"
                ></span>

            </x-supervisor.kpi-card>

            {{-- Total LKH --}}
            <x-supervisor.kpi-card
                title="Total LKH"
                icon="document-check"
                trend="+8%"
                trendType="up"
                description="laporan kunjungan"
            >

                <span
                    x-text="kpi.total_lkh ?? 0"
                ></span>

            </x-supervisor.kpi-card>

            {{-- Pending Approval --}}
            <x-supervisor.kpi-card
                title="Pending Approval"
                icon="clock"
                trend="-4%"
                trendType="down"
                description="butuh review"
            >

                <span
                    x-text="kpi.total_pending_approval ?? 0"
                ></span>

            </x-supervisor.kpi-card>

            {{-- Total Closing --}}
            <x-supervisor.kpi-card
                title="Total Closing"
                icon="trophy"
                trend="+22%"
                trendType="up"
                description="hasil penjualan"
            >

                <span
                    x-text="kpi.total_closing ?? 0"
                ></span>

            </x-supervisor.kpi-card>

        </div>

    </template>

</div>
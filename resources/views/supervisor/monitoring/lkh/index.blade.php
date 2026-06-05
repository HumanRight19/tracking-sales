<x-layout.supervisor>

    <div class="space-y-6">

        {{-- Header --}}
        <div
            class="
                flex flex-col gap-4
                lg:flex-row lg:items-center
                lg:justify-between
            "
        >

            <div>

                <h1 class="text-3xl font-bold">
                    Heatmap Kunjungan
                </h1>

                <p class="mt-1 text-muted">
                    Analisis persebaran aktivitas sales
                </p>

            </div>

            <x-supervisor.heatmap-legend />

        </div>


        {{-- Statistics --}}
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

            <x-supervisor.analytics-stat
                title="Total Area"
                value="24"
                growth="Wilayah aktif"
                icon="map"
            />

            <x-supervisor.analytics-stat
                title="Hotspot Area"
                value="8"
                growth="+2 minggu ini"
                icon="fire"
            />

            <x-supervisor.analytics-stat
                title="Visit Density"
                value="82%"
                growth="Aktivitas tinggi"
                icon="chart-bar"
            />

            <x-supervisor.analytics-stat
                title="Coverage"
                value="91%"
                growth="Area terjangkau"
                icon="globe-alt"
            />

        </div>


        {{-- Main Grid --}}
        <div class="grid gap-6 xl:grid-cols-12">

            {{-- LEFT --}}
            <div class="space-y-6 xl:col-span-8">

                {{-- Heatmap --}}
                <x-ui.section-card
                    title="Regional Heatmap"
                    description="Persebaran kunjungan sales"
                >

                    <div
                        class="
                            relative h-[700px]
                            overflow-hidden rounded-3xl
                            bg-slate-100
                            dark:bg-slate-900
                        "
                    >

                        {{-- Grid --}}
                        <div
                            class="absolute inset-0 opacity-30"
                            style="
                                background-image:
                                linear-gradient(to right, rgba(148,163,184,.12) 1px, transparent 1px),
                                linear-gradient(to bottom, rgba(148,163,184,.12) 1px, transparent 1px);
                                background-size: 45px 45px;
                            "
                        ></div>

                        {{-- Heat Circle --}}
                        <div
                            class="
                                absolute left-[18%] top-[30%]
                                h-44 w-44 rounded-full
                                bg-red-500/50 blur-3xl
                            "
                        ></div>

                        <div
                            class="
                                absolute right-[22%] top-[35%]
                                h-36 w-36 rounded-full
                                bg-amber-400/50 blur-3xl
                            "
                        ></div>

                        <div
                            class="
                                absolute left-[45%] bottom-[18%]
                                h-52 w-52 rounded-full
                                bg-red-500/40 blur-3xl
                            "
                        ></div>

                        <div
                            class="
                                absolute right-[12%] bottom-[22%]
                                h-32 w-32 rounded-full
                                bg-blue-400/40 blur-3xl
                            "
                        ></div>

                    </div>

                </x-ui.section-card>

            </div>


            {{-- RIGHT --}}
            <div class="space-y-6 xl:col-span-4">

                {{-- Hotspot --}}
                <x-ui.section-card
                    title="Hotspot Area"
                    description="Wilayah aktivitas tertinggi"
                >

                    <div class="space-y-4">

                        <x-supervisor.hotspot-card
                            area="Solo Kota"
                            visit="128"
                            closing="31"
                            status="high"
                        />

                        <x-supervisor.hotspot-card
                            area="Sukoharjo"
                            visit="92"
                            closing="24"
                            status="medium"
                        />

                        <x-supervisor.hotspot-card
                            area="Karanganyar"
                            visit="61"
                            closing="13"
                            status="low"
                        />

                    </div>

                </x-ui.section-card>

            </div>

        </div>

    </div>

</x-layout.supervisor>
<x-supervisor-layout>

    <div class="space-y-6">

        {{-- Header --}}
        <div
            class="
                flex flex-col gap-4
                lg:flex-row lg:items-center
                lg:justify-between
            "
        >

            <div
                class="
                    flex flex-col gap-4
                    lg:flex-row lg:items-center
                    lg:justify-between
                "
            >

                <div>

                    <h1 class="text-3xl font-bold">
                        Sales Analytics
                    </h1>

                    <p class="mt-1 text-muted">
                        Statistik performa seluruh sales
                    </p>

                </div>

                <x-ui.export-button
                    :excel="route('supervisor.export.sales.excel')"
                    :pdf="route('supervisor.export.sales.pdf')"
                />

            </div>

        </div>


        {{-- Statistics --}}
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

            <x-supervisor.analytics-stat
                title="Total Kunjungan"
                value="1,248"
                growth="+18% bulan ini"
                icon="map-pin"
            />

            <x-supervisor.analytics-stat
                title="Closing"
                value="312"
                growth="+11% bulan ini"
                icon="check-badge"
            />

            <x-supervisor.analytics-stat
                title="Conversion Rate"
                value="25%"
                growth="+3% meningkat"
                icon="chart-pie"
            />

            <x-supervisor.analytics-stat
                title="Pending Approval"
                value="28"
                growth="Perlu review"
                icon="clipboard-document-check"
            />

        </div>


        {{-- Main Grid --}}
        <div class="grid gap-6 xl:grid-cols-12">

            {{-- LEFT --}}
            <div class="space-y-6 xl:col-span-8">

                {{-- Fake Analytics Chart --}}
                <x-ui.section-card
                    title="Performance Overview"
                    description="Grafik aktivitas sales"
                >

                    <div
                        class="
                            relative h-[400px]
                            overflow-hidden rounded-3xl
                            bg-slate-100
                            dark:bg-slate-900
                        "
                    >

                        {{-- Fake Bars --}}
                        <div
                            class="
                                absolute inset-x-0 bottom-0
                                flex h-full items-end justify-around
                                px-8 pb-8
                            "
                        >

                            <div class="w-12 rounded-t-3xl bg-blue-500 h-[40%]"></div>

                            <div class="w-12 rounded-t-3xl bg-blue-500 h-[70%]"></div>

                            <div class="w-12 rounded-t-3xl bg-blue-500 h-[55%]"></div>

                            <div class="w-12 rounded-t-3xl bg-blue-500 h-[90%]"></div>

                            <div class="w-12 rounded-t-3xl bg-blue-500 h-[65%]"></div>

                            <div class="w-12 rounded-t-3xl bg-blue-500 h-[80%]"></div>

                        </div>

                    </div>

                </x-ui.section-card>

            </div>


            {{-- RIGHT --}}
            <div class="space-y-6 xl:col-span-4">

                {{-- Ranking --}}
                <x-ui.section-card
                    title="Top Sales Ranking"
                    description="Performa terbaik bulan ini"
                >

                    <div class="space-y-4">

                        <x-supervisor.sales-ranking-item
                            rank="1"
                            name="Aldo"
                            branch="Solo"
                            closing="32"
                            visit="71"
                        />

                        <x-supervisor.sales-ranking-item
                            rank="2"
                            name="Rina"
                            branch="Klaten"
                            closing="28"
                            visit="64"
                        />

                        <x-supervisor.sales-ranking-item
                            rank="3"
                            name="Budi"
                            branch="Boyolali"
                            closing="24"
                            visit="53"
                        />

                    </div>

                </x-ui.section-card>

            </div>

        </div>

    </div>

</x-supervisor-layout>
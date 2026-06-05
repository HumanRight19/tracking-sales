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

            <div>

                <h1 class="text-3xl font-bold">
                    Live Map Monitoring
                </h1>

                <p class="mt-1 text-muted">
                    Monitoring realtime lokasi seluruh sales
                </p>

            </div>

        </div>


        {{-- Toolbar --}}
        <div
            class="
                flex flex-col gap-4
                rounded-3xl border border-default
                bg-surface p-5 shadow-soft
                xl:flex-row xl:items-center
                xl:justify-between
            "
        >

            {{-- Left --}}
            <div class="flex flex-1 flex-col gap-4 lg:flex-row">

                {{-- Search --}}
                <div class="flex-1">

                    <x-forms.search
                        placeholder="Cari sales..."
                    />

                </div>

                {{-- Filter --}}
                <select
                    class="
                        rounded-2xl border border-default
                        bg-surface px-4 py-3
                        text-sm shadow-soft
                    "
                >

                    <option>
                        Semua Status
                    </option>

                    <option>
                        Online
                    </option>

                    <option>
                        Offline
                    </option>

                    <option>
                        Sedang Kunjungan
                    </option>

                </select>

            </div>

            {{-- Right --}}
            <div class="flex items-center gap-3">

                <div class="flex items-center gap-2">

                    <div class="h-2.5 w-2.5 rounded-full bg-emerald-500"></div>

                    <p class="text-sm font-medium">
                        Live Tracking Active
                    </p>

                </div>

            </div>

        </div>


        {{-- Workspace --}}
        <div
            class="
                grid gap-6
                xl:grid-cols-[380px_minmax(0,1fr)]
            "
        >

            {{-- LEFT SIDE --}}
            <div
                class="
                    overflow-hidden rounded-3xl
                    border border-default
                    bg-surface shadow-soft
                "
            >

                {{-- Header --}}
                <div
                    class="
                        border-b border-default
                        px-5 py-4
                    "
                >

                    <h2 class="font-bold">
                        Sales Activity
                    </h2>

                </div>

                {{-- List --}}
                <div class="divide-y divide-default">

                    <x-supervisor.map-sales-item />

                    <x-supervisor.map-sales-item />

                    <x-supervisor.map-sales-item />

                    <x-supervisor.map-sales-item />

                </div>

            </div>


            {{-- RIGHT SIDE --}}
            <div
                class="
                    relative overflow-hidden
                    rounded-3xl border border-default
                    bg-surface shadow-soft
                "
            >

                {{-- Fake Map --}}
                <div
                    class="
                        relative h-[750px]
                        overflow-hidden
                        bg-slate-100
                        dark:bg-slate-900
                    "
                >

                    {{-- Grid --}}
                    <div
                        class="
                            absolute inset-0
                            opacity-40
                        "
                        style="
                            background-image:
                            linear-gradient(to right, rgba(148,163,184,.15) 1px, transparent 1px),
                            linear-gradient(to bottom, rgba(148,163,184,.15) 1px, transparent 1px);
                            background-size: 40px 40px;
                        "
                    ></div>


                    {{-- Marker --}}
                    <div
                        class="
                            absolute left-[25%] top-[30%]
                            flex flex-col items-center
                        "
                    >

                        <div
                            class="
                                flex h-14 w-14 items-center justify-center
                                rounded-full border-4 border-white
                                bg-emerald-500
                                text-white shadow-2xl
                            "
                        >

                            <x-heroicon-o-user class="h-6 w-6" />

                        </div>

                        <div
                            class="
                                mt-3 rounded-2xl
                                bg-white px-4 py-3
                                shadow-soft
                                dark:bg-slate-800
                            "
                        >

                            <h3 class="text-sm font-bold">
                                Aldo
                            </h3>

                            <p class="text-xs text-muted">
                                PT Maju Bersama
                            </p>

                        </div>

                    </div>


                    {{-- Marker --}}
                    <div
                        class="
                            absolute right-[22%] top-[45%]
                            flex flex-col items-center
                        "
                    >

                        <div
                            class="
                                flex h-14 w-14 items-center justify-center
                                rounded-full border-4 border-white
                                bg-blue-500
                                text-white shadow-2xl
                            "
                        >

                            <x-heroicon-o-user class="h-6 w-6" />

                        </div>

                        <div
                            class="
                                mt-3 rounded-2xl
                                bg-white px-4 py-3
                                shadow-soft
                                dark:bg-slate-800
                            "
                        >

                            <h3 class="text-sm font-bold">
                                Rina
                            </h3>

                            <p class="text-xs text-muted">
                                PT Sumber Rejeki
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-supervisor-layout>
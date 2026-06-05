<x-supervisor-layout>

    <div class="space-y-6">

        {{-- ===================================================== --}}
        {{-- Header --}}
        {{-- ===================================================== --}}

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

            <div>

                <h1 class="text-3xl font-bold">
                    Monitoring RKH
                </h1>

                <p class="mt-1 text-muted">
                    Monitoring jadwal kunjungan seluruh sales
                </p>

            </div>

            {{-- Filter --}}
            <div class="flex flex-wrap items-center gap-3">

                <select
                    class="
                        rounded-2xl border border-default
                        bg-surface px-4 py-3
                        text-sm
                        shadow-soft
                        focus:outline-none
                    "
                >
                    <option>
                        Semua Sales
                    </option>

                    <option>
                        Aldo
                    </option>

                    <option>
                        Rina
                    </option>

                    <option>
                        Budi
                    </option>
                </select>

                <select
                    class="
                        rounded-2xl border border-default
                        bg-surface px-4 py-3
                        text-sm
                        shadow-soft
                        focus:outline-none
                    "
                >
                    <option>
                        Semua Status
                    </option>

                    <option>
                        Terjadwal
                    </option>

                    <option>
                        Overdue
                    </option>

                    <option>
                        Pending Approval
                    </option>
                </select>

            </div>

        </div>


        {{-- Toolbar --}}
        <div
            class="
                flex flex-col gap-4
                rounded-3xl border border-default
                bg-surface p-5 shadow-soft
                xl:flex-row xl:items-center xl:justify-between
            "
        >

            {{-- Left --}}
            <div class="flex flex-1 flex-col gap-4 lg:flex-row">

                {{-- Search --}}
                <div class="flex-1">

                    <x-forms.search
                        placeholder="Cari sales atau instansi..."
                    />

                </div>

                {{-- Status --}}
                <select
                    class="
                        rounded-2xl border border-default
                        bg-surface px-4 py-3 text-sm
                        shadow-soft
                    "
                >

                    <option>
                        Semua Status
                    </option>

                    <option>
                        Terjadwal
                    </option>

                    <option>
                        Proses
                    </option>

                    <option>
                        Closing
                    </option>

                </select>

                {{-- Sales --}}
                <select
                    class="
                        rounded-2xl border border-default
                        bg-surface px-4 py-3 text-sm
                        shadow-soft
                    "
                >

                    <option>
                        Semua Sales
                    </option>

                    <option>
                        Aldo
                    </option>

                    <option>
                        Rina
                    </option>

                </select>

            </div>

            {{-- Right --}}
            <div class="flex items-center gap-3">

                <x-ui.button
                    variant="secondary"
                    icon="arrow-down-tray"
                >
                    Export
                </x-ui.button>

            </div>

        </div>


        {{-- Table --}}
        <div
            class="
                overflow-hidden rounded-3xl
                border border-default
                bg-surface shadow-soft
            "
        >
            <div
                class="
                    grid grid-cols-12 gap-4
                    border-b border-default
                    bg-slate-50 px-6 py-4
                    text-xs font-bold uppercase tracking-wide
                    text-muted
                    dark:bg-slate-900
                "
            >

                <div class="col-span-2">
                    Sales
                </div>

                <div class="col-span-3">
                    Instansi
                </div>

                <div class="col-span-2">
                    Status
                </div>

                <div class="col-span-2">
                    GPS
                </div>

                <div class="col-span-2">
                    Last Update
                </div>

                <div class="col-span-1">
                </div>

            </div>

            <div class="divide-y divide-default">

                <x-supervisor.monitoring-row />

                <x-supervisor.monitoring-row />

                <x-supervisor.monitoring-row />

                <x-supervisor.monitoring-row />

            </div>

        </div>
        </div>
    </div>

</x-supervisor-layout>
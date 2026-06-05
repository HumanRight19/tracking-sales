<x-supervisor-layout>

    <div class="space-y-6">

        {{-- ===================================================== --}}
        {{-- Header --}}
        {{-- ===================================================== --}}

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

            <div>

                <h1 class="text-3xl font-bold">
                    Monitoring LKH
                </h1>

                <p class="mt-1 text-muted">
                    Monitoring aktivitas lapangan sales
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
                        Semua Outcome
                    </option>

                    <option>
                        Closing
                    </option>

                    <option>
                        Hot
                    </option>

                    <option>
                        Warm
                    </option>

                    <option>
                        Cold
                    </option>
                </select>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- Statistics --}}
        {{-- ===================================================== --}}

        <div class="grid gap-4 lg:grid-cols-4">

            {{-- Visit --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <p class="text-sm text-muted">
                    Total Visit Hari Ini
                </p>

                <h3 class="mt-3 text-4xl font-bold">
                    27
                </h3>

            </div>

            {{-- Closing --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <p class="text-sm text-muted">
                    Closing
                </p>

                <h3 class="mt-3 text-4xl font-bold text-emerald-500">
                    9
                </h3>

            </div>

            {{-- Audit --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <p class="text-sm text-muted">
                    Audit Flag
                </p>

                <h3 class="mt-3 text-4xl font-bold text-red-500">
                    3
                </h3>

            </div>

            {{-- GPS Invalid --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <p class="text-sm text-muted">
                    GPS Invalid
                </p>

                <h3 class="mt-3 text-4xl font-bold text-amber-500">
                    2
                </h3>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- Activity Workspace --}}
        {{-- ===================================================== --}}

        <div class="grid gap-5">

            <x-supervisor.lkh-monitoring-card />

            <x-supervisor.lkh-monitoring-card />

            <x-supervisor.lkh-monitoring-card />

        </div>

    </div>

</x-supervisor-layout>
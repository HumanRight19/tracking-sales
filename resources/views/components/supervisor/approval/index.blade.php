<x-layout.supervisor>

    <div class="space-y-6">

        {{-- ===================================================== --}}
        {{-- Header --}}
        {{-- ===================================================== --}}

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

            <div>

                <h1 class="text-3xl font-bold">
                    Approval RKH
                </h1>

                <p class="mt-1 text-muted">
                    Persetujuan jadwal kunjungan sales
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
                        Pending
                    </option>

                    <option>
                        Revisi
                    </option>
                </select>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- Statistics --}}
        {{-- ===================================================== --}}

        <div class="grid gap-4 lg:grid-cols-4">

            {{-- Pending --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <p class="text-sm text-muted">
                    Pending Approval
                </p>

                <h3 class="mt-3 text-4xl font-bold">
                    12
                </h3>

            </div>

            {{-- Approved --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <p class="text-sm text-muted">
                    Approved Today
                </p>

                <h3 class="mt-3 text-4xl font-bold">
                    8
                </h3>

            </div>

            {{-- Rejected --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <p class="text-sm text-muted">
                    Rejected
                </p>

                <h3 class="mt-3 text-4xl font-bold">
                    2
                </h3>

            </div>

            {{-- Revisi --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <p class="text-sm text-muted">
                    Revisi
                </p>

                <h3 class="mt-3 text-4xl font-bold">
                    3
                </h3>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- Approval Workspace --}}
        {{-- ===================================================== --}}

        <div class="grid gap-5">

            {{-- Card --}}
            <x-supervisor.approval-card />

            <x-supervisor.approval-card />

            <x-supervisor.approval-card />

        </div>

    </div>

</x-layout.supervisor>
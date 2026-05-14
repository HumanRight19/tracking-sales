<x-app-layout>

    <div class="space-y-6 p-4 lg:p-6">

        {{-- Header --}}
        <x-ui.section-header
            title="RKH"
            description="Planning dan scheduling kunjungan"
        />

        {{-- Filter --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

            {{-- Status Filter --}}
            <div class="w-full sm:max-w-xs">

                <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Filter Status
                </label>

                <select
                    class="
                        w-full rounded-2xl border border-slate-200
                        bg-white px-4 py-3 text-sm font-medium
                        text-slate-700 shadow-sm
                        transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20
                        dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200
                    "
                >
                    <option value="all">Semua</option>
                    <option value="terjadwal">Terjadwal</option>
                    <option value="pending_approval">Pending Approval</option>
                    <option value="jadwal_ulang">Jadwal Ulang</option>
                    <option value="approved">Approved</option>
                    <option value="expired">Expired</option>
                </select>

            </div>

        </div>

        {{-- List --}}
        <div class="space-y-4">

            <x-cards.rkh-card />

            <x-cards.rkh-card />

            <x-cards.rkh-card />

        </div>

    </div>

    {{-- FAB --}}
    <x-ui.fab
        icon="plus"
        x-on:click="$dispatch('open-sheet', 'create-rkh-sheet')"
    />

    {{-- Create RKH --}}
    <x-sales.rkh.create-rkh-sheet />

    {{-- Modal Detail --}}
    <x-sales.rkh.rkh-detail-modal />

    {{-- Rescedule --}}
    <x-sales.rkh.reschedule-sheet />

</x-app-layout>
<x-layout.supervisor>

    <div class="space-y-6">

        {{-- ===================================================== --}}
        {{-- Header --}}
        {{-- ===================================================== --}}

        <div
            class="
                sticky top-0 z-20
                rounded-3xl border border-default
                bg-surface/90 p-5
                shadow-soft backdrop-blur-xl
            "
        >

            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                {{-- Left --}}
                <div>

                    <div class="flex items-center gap-3">

                        <h1 class="text-3xl font-bold">
                            Approval RKH
                        </h1>

                        <div
                            class="
                                rounded-full bg-amber-100
                                px-3 py-1 text-xs font-bold
                                text-amber-700
                                dark:bg-amber-500/20 dark:text-amber-300
                            "
                        >
                            12 Pending
                        </div>

                    </div>

                    <p class="mt-1 text-muted">
                        Persetujuan jadwal kunjungan sales
                    </p>

                </div>

                {{-- Right --}}
                <div class="flex flex-wrap items-center gap-3">

                    {{-- Search --}}
                    <div class="relative">

                        <x-heroicon-o-magnifying-glass
                            class="
                                absolute left-4 top-1/2 h-5 w-5
                                -translate-y-1/2 text-slate-400
                            "
                        />

                        <input
                            type="text"
                            placeholder="Cari sales atau instansi..."
                            class="
                                w-72 rounded-2xl border border-default
                                bg-surface py-3 pl-11 pr-4
                                text-sm shadow-soft
                                focus:outline-none
                            "
                        >

                    </div>

                    {{-- Sales --}}
                    <select
                        class="
                            rounded-2xl border border-default
                            bg-surface px-4 py-3
                            text-sm shadow-soft
                            focus:outline-none
                        "
                    >
                        <option>Semua Sales</option>
                        <option>Aldo</option>
                        <option>Rina</option>
                    </select>

                    {{-- Status --}}
                    <select
                        class="
                            rounded-2xl border border-default
                            bg-surface px-4 py-3
                            text-sm shadow-soft
                            focus:outline-none
                        "
                    >
                        <option>Semua Status</option>
                        <option>Pending</option>
                        <option>Approved</option>
                        <option>Rejected</option>
                        <option>Revisi</option>
                    </select>

                </div>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- Statistics --}}
        {{-- ===================================================== --}}

        <div class="grid gap-4 md:grid-cols-2 2xl:grid-cols-4">

            {{-- Pending --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <div class="flex items-start justify-between">

                    <div>

                        <p class="text-sm text-muted">
                            Pending Approval
                        </p>

                        <h3 class="mt-3 text-4xl font-bold">
                            12
                        </h3>

                    </div>

                    <div
                        class="
                            flex h-14 w-14 items-center justify-center
                            rounded-2xl
                            bg-amber-100 text-amber-600
                            dark:bg-amber-500/20 dark:text-amber-300
                        "
                    >

                        <x-heroicon-o-clipboard-document-check class="h-7 w-7" />

                    </div>

                </div>

            </div>

            {{-- Approved --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <div class="flex items-start justify-between">

                    <div>

                        <p class="text-sm text-muted">
                            Aproved Today
                        </p>

                        <h3 class="mt-3 text-4xl font-bold">
                            8
                        </h3>

                    </div>

                    <div
                        class="
                            flex h-14 w-14 items-center justify-center
                            rounded-2xl
                            bg-amber-100 text-amber-600
                            dark:bg-amber-500/20 dark:text-amber-300
                        "
                    >

                        <x-heroicon-o-clipboard-document-check class="h-7 w-7" />

                    </div>

                </div>

            </div>

            {{-- Rejected --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <div class="flex items-start justify-between">

                    <div>

                        <p class="text-sm text-muted">
                            Rejected
                        </p>

                        <h3 class="mt-3 text-4xl font-bold">
                            2
                        </h3>

                    </div>

                    <div
                        class="
                            flex h-14 w-14 items-center justify-center
                            rounded-2xl
                            bg-amber-100 text-amber-600
                            dark:bg-amber-500/20 dark:text-amber-300
                        "
                    >

                        <x-heroicon-o-clipboard-document-check class="h-7 w-7" />

                    </div>

                </div>

            </div>

            {{-- Revisi --}}
            <div
                class="
                    rounded-3xl border border-default
                    bg-surface p-5 shadow-soft
                "
            >

                <div class="flex items-start justify-between">

                    <div>

                        <p class="text-sm text-muted">
                            Revisi
                        </p>

                        <h3 class="mt-3 text-4xl font-bold">
                            3
                        </h3>

                    </div>

                    <div
                        class="
                            flex h-14 w-14 items-center justify-center
                            rounded-2xl
                            bg-amber-100 text-amber-600
                            dark:bg-amber-500/20 dark:text-amber-300
                        "
                    >

                        <x-heroicon-o-clipboard-document-check class="h-7 w-7" />

                    </div>

                </div>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- Approval Workspace --}}
        {{-- ===================================================== --}}

        <div class="flex items-center justify-between">

            <div>

                <h2 class="text-xl font-bold">
                    Approval Queue
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Prioritas persetujuan terbaru
                </p>

            </div>

            <div
                class="
                    rounded-2xl border border-default
                    bg-surface px-4 py-2
                    text-sm font-medium
                "
            >
                12 Pending Approval
            </div>

        </div>

        <div
            x-data="{
                selectedApproval: {
                    sales: 'Aldo',
                    company: 'PT Maju Bersama',
                    time: '13 Mei 2026 • 09:00',
                    status: 'pending'
                }
            }"

            class="
                grid gap-6
                xl:grid-cols-[420px_minmax(0,1fr)]
            "
        >

            {{-- LEFT SIDE --}}
            <div class="space-y-4">

                <x-supervisor.approval-card
                    sales="Aldo"
                    company="PT Maju Bersama"
                    x-on:click="
                        selectedApproval = {
                            sales: 'Aldo',
                            company: 'PT Maju Bersama',
                            time: '13 Mei 2026 • 09:00',
                            status: 'pending'
                        }
                    "
                />

                <x-supervisor.approval-card
                    sales="Rina"
                    company="PT Sumber Rejeki"
                    x-on:click="
                        selectedApproval = {
                            sales: 'Rina',
                            company: 'PT Sumber Rejeki',
                            time: '13 Mei 2026 • 10:30',
                            status: 'pending'
                        }
                    "
                />

                <x-supervisor.approval-card
                    sales="Budi"
                    company="PT Makmur Jaya"
                    x-on:click="
                        selectedApproval = {
                            sales: 'Budi',
                            company: 'PT Makmur Jaya',
                            time: '13 Mei 2026 • 11:20',
                            status: 'pending'
                        }
                    "
                />

            </div>

            {{-- RIGHT SIDE --}}
            <div
                class="
                    sticky top-24 hidden
                    h-[calc(100vh-8rem)]
                    overflow-hidden
                    rounded-3xl border border-default
                    bg-surface shadow-soft
                    xl:flex xl:flex-col
                "
            ></div>

            {{-- Header --}}
            <div
                class="
                    border-b border-default
                    p-6
                "
            >

                <div class="flex items-start justify-between">

                    <div>

                        <h2
                            x-text="selectedApproval.company"
                            class="text-2xl font-bold"
                        ></h2>

                        <p
                            x-text="'Sales: ' + selectedApproval.sales"
                            class="mt-2 text-sm text-muted"
                        ></p>

                    </div>

                    <x-badges.status status="pending_approval" />

                </div>

            </div>

            {{-- Content --}}
            <div class="flex-1 space-y-6 overflow-y-auto p-6">

                {{-- Informasi --}}
                <x-forms.section
                    title="Informasi Kunjungan"
                    description="Detail pengajuan RKH"
                >

                    <div class="grid gap-4 lg:grid-cols-2">

                        <div
                            class="
                                rounded-2xl bg-slate-100
                                p-4 dark:bg-slate-800
                            "
                        >

                            <p class="text-xs text-muted">
                                Tanggal
                            </p>

                            <h3 class="mt-2 text-lg font-bold">
                                13 Mei 2026
                            </h3>

                        </div>

                        <div
                            class="
                                rounded-2xl bg-slate-100
                                p-4 dark:bg-slate-800
                            "
                        >

                            <p class="text-xs text-muted">
                                Jam
                            </p>

                            <h3 class="mt-2 text-lg font-bold">
                                09:00 WIB
                            </h3>

                        </div>

                    </div>

                </x-forms.section>

                {{-- Timeline --}}
                <x-forms.section
                    title="Timeline Aktivitas"
                    description="Aktivitas terbaru sales"
                >

                    <div class="space-y-4">

                        <x-timeline.item
                            title="RKH dibuat"
                            time="08:30"
                            status="terjadwal"
                        >
                            Sales membuat pengajuan kunjungan
                        </x-timeline.item>

                        <x-timeline.item
                            title="Menunggu approval"
                            time="09:00"
                            status="pending_approval"
                        >
                            Menunggu supervisor
                        </x-timeline.item>

                    </div>

                </x-forms.section>

            </div>

            {{-- Footer --}}
            <div
                class="
                    flex items-center justify-end gap-3
                    border-t border-default
                    p-6
                "
            >

                <x-ui.button
                    variant="secondary"
                >
                    Revisi
                </x-ui.button>

                <x-ui.button>
                    Approve
                </x-ui.button>

            </div>

        </div>
        </div>

                {{-- Card --}}
                <x-supervisor.approval-card />

                <x-supervisor.approval-card />

                <x-supervisor.approval-card />

            </div>

        </div>

</x-layout.supervisor>
<x-app-layout>

    <div class="space-y-6 p-4 lg:p-6">

        {{-- Header --}}
        <x-ui.section-header
            title="Supervisor Dashboard"
            description="Monitoring aktivitas sales dan approval RKH"
        />

        {{-- Top Statistics --}}
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

            {{-- Pending Approval --}}
            <x-cards.stat-card
                title="Pending Approval"
                value="12"
                icon="clipboard-document-check"
                color="amber"
            />

            {{-- Total Closing --}}
            <x-cards.stat-card
                title="Total Closing"
                value="28"
                icon="check-badge"
                color="emerald"
            />

            {{-- Overdue --}}
            <x-cards.stat-card
                title="Overdue"
                value="5"
                icon="clock"
                color="red"
            />

            {{-- Active Follow Up --}}
            <x-cards.stat-card
                title="Active Follow Up"
                value="41"
                icon="arrow-path"
                color="blue"
            />

        </div>

        {{-- Main Grid --}}
        <div class="grid gap-6 xl:grid-cols-12">

            {{-- Left --}}
            <div class="space-y-6 xl:col-span-8">

                {{-- Pending Approval --}}
                <x-ui.section-card
                    title="Pending Approval"
                    description="RKH yang membutuhkan persetujuan"
                >

                    <div class="space-y-4">

                        <x-cards.approval-card />

                        <x-cards.approval-card />

                        <x-cards.approval-card />

                    </div>

                </x-ui.section-card>

                {{-- Sales Monitoring --}}
                <x-ui.section-card
                    title="Sales Monitoring"
                    description="Aktivitas seluruh sales"
                >

                    <div class="grid gap-4 lg:grid-cols-2">

                        <x-cards.sales-monitor-card />

                        <x-cards.sales-monitor-card />

                        <x-cards.sales-monitor-card />

                        <x-cards.sales-monitor-card />

                    </div>

                </x-ui.section-card>

            </div>

            {{-- Right --}}
            <div class="space-y-6 xl:col-span-4">

                {{-- Performance --}}
                <x-ui.section-card
                    title="Performance Statistics"
                    description="Statistik kategori nasabah"
                >

                    <div class="space-y-4">

                        <x-ui.progress-item
                            label="Hot"
                            value="18"
                            color="red"
                        />

                        <x-ui.progress-item
                            label="Warm"
                            value="31"
                            color="amber"
                        />

                        <x-ui.progress-item
                            label="Cold"
                            value="22"
                            color="blue"
                        />

                        <x-ui.progress-item
                            label="Closing"
                            value="12"
                            color="emerald"
                        />

                    </div>

                </x-ui.section-card>

                {{-- Activity Timeline --}}
                <x-ui.section-card
                    title="Activity Timeline"
                    description="Aktivitas terbaru"
                >

                    <div class="space-y-4">

                        <x-timeline.item
                            title="Aldo upload bukti kunjungan"
                            time="10 menit lalu"
                            status="proses"
                        >
                            PT Maju Bersama
                        </x-timeline.item>

                        <x-timeline.item
                            title="Rina membuat RKH baru"
                            time="25 menit lalu"
                            status="terjadwal"
                        >
                            PT Sumber Rejeki
                        </x-timeline.item>

                        <x-timeline.item
                            title="Budi closing nasabah"
                            time="1 jam lalu"
                            status="closing"
                        >
                            PT Makmur Jaya
                        </x-timeline.item>

                    </div>

                </x-ui.section-card>

            </div>

        </div>

    </div>

</x-app-layout>

<x-supervisor.approval-detail />
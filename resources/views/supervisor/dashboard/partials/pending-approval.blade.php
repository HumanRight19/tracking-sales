<div>

    <x-ui.section-card
        title="Pending Approval"
        description="RKH yang membutuhkan persetujuan"
    >

        {{-- LOADING --}}
        <template x-if="loading.approvals">

            <div class="space-y-4">

                <template x-for="i in 4" :key="i">

                    <div
                        class="
                            h-32 rounded-3xl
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
        <template x-if="!loading.approvals">

            <div class="space-y-4">

                {{-- DATA --}}
                <template
                    x-if="pendingApprovals.length > 0"
                >

                    <div class="space-y-4">

                        <template
                            x-for="approval in pendingApprovals"
                            :key="approval.uuid"
                        >

                            <x-cards.approval-card
                                ::sales="approval.sales"
                                ::company="approval.company"
                                ::date="approval.date"
                                ::status="approval.status"
                            />

                        </template>

                    </div>

                </template>

                {{-- EMPTY STATE --}}
                <template
                    x-if="pendingApprovals.length === 0"
                >

                    <x-ui.empty-state
                        icon="clipboard-document-check"
                        title="Tidak Ada Approval"
                        description="Semua RKH telah diproses. Approval baru akan muncul ketika sales mengirimkan pengajuan baru."
                    />

                </template>

            </div>

        </template>

    </x-ui.section-card>

</div>
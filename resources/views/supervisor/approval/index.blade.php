@php
use App\Support\ApprovalStatus;
@endphp

<x-supervisor-layout>

    <div 
        x-data="approvalWorkspace({

            stats: @js($stats),

            approvals: @js(

                $approvals->map(function ($approval) {

                    return [

                        'id' => $approval->id,

                        'uuid' => $approval->uuid,

                        'sales' =>
                            $approval->user?->name,

                        'company' =>
                            $approval->daprok?->nama_instansi,

                        'date' =>
                            optional(
                                $approval->tanggal_rencana_pelaksanaan
                            )?->format('d M Y'),

                        'follow_up' =>
                            $approval->level_follow_up,

                        'note' =>
                            $approval->catatan_sales,

                        'approval_status' =>
                            $approval->approvalStatus?->kode_status,

                        'approval_badge' => match (
                            $approval->approvalStatus?->kode_status
                        ) {

                            ApprovalStatus::APPROVED
                                => 'approved',

                            ApprovalStatus::REJECTED
                                => 'rejected',

                            ApprovalStatus::REVISION
                                => 'revision',

                            default
                                => 'pending_approval',
                        },

                        'approve_url' =>
                            route('supervisor.approval.approve'),

                        'reject_url' =>
                            route('supervisor.approval.reject'),

                        'revision_url' =>
                            route('supervisor.approval.revision'),
                    ];

                })

            ),

            selected: @js($selectedApproval?->uuid),

        })"

        x-init="
            if(selectedApproval){
                loadHistory(selectedApproval.id)
            }

            startPolling()
        "

        class="space-y-6"
    >

        {{-- ===================================================== --}}
        {{-- HEADER --}}
        {{-- ===================================================== --}}

        <div
            class="
                sticky top-0 z-20
                rounded-3xl border border-default
                bg-surface/90 p-5
                shadow-soft backdrop-blur-xl
            "
        >

            <div
                class="
                    flex flex-col gap-5
                    lg:flex-row lg:items-center lg:justify-between
                "
            >

                {{-- LEFT --}}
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
                                dark:bg-amber-500/20
                                dark:text-amber-300
                            "
                        >
                            <span x-text="stats.pending"></span>
                            Pending
                        </div>

                    </div>

                    <p class="mt-1 text-muted">
                        Persetujuan jadwal kunjungan sales
                    </p>

                </div>

                {{-- FILTER --}}
                <form
                    method="GET"
                    action="{{ route('supervisor.approval.index') }}"
                    class="flex flex-col gap-3 lg:flex-row"
                >

                    {{-- SEARCH --}}
                    <div class="relative">

                        <x-heroicon-o-magnifying-glass
                            class="
                                absolute left-4 top-1/2 h-5 w-5
                                -translate-y-1/2 text-slate-400
                            "
                        />

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari sales atau instansi..."
                            class="
                                w-full lg:w-72
                                rounded-2xl border border-default
                                bg-surface py-3 pl-11 pr-4
                                text-sm shadow-soft
                                focus:outline-none
                            "
                        >

                    </div>

                    {{-- STATUS --}}
                    <select
                        name="status"
                        class="
                            rounded-2xl border border-default
                            bg-surface px-4 py-3
                            text-sm shadow-soft
                            focus:outline-none
                        "
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option
                            value="PENDING"
                            @selected(request('status') === 'PENDING')
                        >
                            Pending
                        </option>

                        <option
                            value="APPROVED"
                            @selected(request('status') === 'APPROVED')
                        >
                            Approved
                        </option>

                        <option
                            value="REJECTED"
                            @selected(request('status') === 'REJECTED')
                        >
                            Rejected
                        </option>

                        <option
                            value="REVISION"
                            @selected(request('status') === 'REVISION')
                        >
                            Revision
                        </option>

                    </select>

                    <x-ui.button type="submit">
                        Filter
                    </x-ui.button>

                </form>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- STATISTICS --}}
        {{-- ===================================================== --}}

        <div class="grid gap-4 md:grid-cols-2 2xl:grid-cols-4">

            <x-cards.stat-card
                title="Pending Approval"
                :value="$stats['pending']"
                icon="clipboard-document-check"
                color="amber"
            />

            <x-cards.stat-card
                title="Approved"
                :value="$stats['approved']"
                icon="check-badge"
                color="emerald"
            />

            <x-cards.stat-card
                title="Rejected"
                :value="$stats['rejected']"
                icon="x-circle"
                color="red"
            />

            <x-cards.stat-card
                title="Revision"
                :value="$stats['revision']"
                icon="arrow-path"
                color="blue"
            />

        </div>

        {{-- ===================================================== --}}
        {{-- APPROVAL WORKSPACE --}}
        {{-- ===================================================== --}}

        <div
            class="
                grid gap-6
                xl:grid-cols-[420px_minmax(0,1fr)]
            "
        >

            {{-- LEFT SIDE --}}
            <div class="space-y-4">

                <template
                    x-if="approvals.length === 0"
                >
                    <x-ui.empty-state
                        title="Tidak ada approval"
                        description="Belum ada RKH yang memerlukan persetujuan."
                        icon="clipboard-document-check"
                    />
                </template>

                <template
                    x-if="approvals.length > 0"
                >

                    <div class="space-y-4">
                        <template
                            x-for="approval in approvals"
                            :key="approval.uuid"
                        >

                            <div

                                x-on:click="
                                    selectApproval(approval)
                                "

                                x-bind:class="
                                    selectedApproval?.uuid === approval.uuid
                                    ? 'ring-2 ring-emerald-500 scale-[0.98]'
                                    : ''
                                "

                                class="
                                    cursor-pointer rounded-3xl
                                    transition-all duration-200
                                "
                            >

                                <x-supervisor.approval-card
                                    x-bind:sales="approval.sales"
                                    x-bind:company="approval.company"
                                    x-bind:date="approval.date"
                                    x-bind:follow-up="approval.follow_up"
                                    x-bind:status="approval.approval_badge"
                                />

                            </div>

                        </template>
                    </div>
                </template>    
            </div>

            {{-- RIGHT SIDE --}}
            <div
                class="
                    min-w-0
                    sticky top-24 hidden
                    max-h-[calc(100vh-8rem)]
                    overflow-hidden
                    rounded-3xl border border-default
                    bg-surface shadow-soft
                    xl:flex xl:flex-col
                "
            >

                <template x-if="selectedApproval">

                    <div class="flex h-full flex-col">

                        {{-- HEADER --}}
                        <div
                            class="
                                border-b border-default
                                p-6
                            "
                        >

                            <div class="flex items-start justify-between">

                                <div>

                                    <h2
                                        class="text-2xl font-bold"
                                        x-text="selectedApproval.company"
                                    ></h2>

                                    <p class="mt-2 text-sm text-muted">

                                        Sales:
                                        <span
                                            x-text="selectedApproval.sales"
                                        ></span>

                                    </p>

                                </div>

                                <span
                                    x-text="selectedApproval.approval_status"
                                    class="
                                        rounded-full
                                        px-3 py-1
                                        text-xs
                                        font-semibold
                                        bg-slate-100
                                    "
                                ></span>

                            </div>

                        </div>

                        {{-- CONTENT --}}
                        <div class="flex-1 space-y-6 overflow-y-auto p-6">

                            <x-forms.section
                                title="Informasi Kunjungan"
                                description="Detail pengajuan RKH"
                            >
                                <x-forms.section
                                    title="Riwayat Approval"
                                    description="Histori keputusan supervisor"
                                >

                                    <div class="space-y-3">

                                        <template
                                            x-for="item in history"
                                            :key="item.id"
                                        >

                                            <div
                                                class="
                                                    rounded-2xl
                                                    border border-default
                                                    p-4
                                                "
                                            >

                                                <div class="flex justify-between">

                                                    <span
                                                        class="font-semibold"
                                                        x-text="item.approval_action"
                                                    ></span>

                                                    <span
                                                        class="text-xs text-muted"
                                                        x-text="item.acted_at"
                                                    ></span>

                                                </div>

                                                <p
                                                    class="mt-2 text-sm"
                                                    x-text="
                                                        item.approval_note
                                                        ?? '-'
                                                    "
                                                ></p>

                                            </div>

                                        </template>

                                    </div>

                                </x-forms.section>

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

                                        <h3
                                            class="mt-2 text-lg font-bold"
                                            x-text="selectedApproval.date"
                                        ></h3>

                                    </div>

                                    <div
                                        class="
                                            rounded-2xl bg-slate-100
                                            p-4 dark:bg-slate-800
                                        "
                                    >

                                        <p class="text-xs text-muted">
                                            Follow Up Level
                                        </p>

                                        <h3
                                            class="mt-2 text-lg font-bold"
                                            x-text="selectedApproval.follow_up"
                                        ></h3>

                                    </div>

                                </div>

                            </x-forms.section>

                            <x-forms.section
                                title="Catatan Sales"
                                description="Keterangan dari sales"
                            >

                                <div
                                    class="
                                        rounded-2xl bg-slate-100
                                        p-4 text-sm
                                        dark:bg-slate-800
                                    "
                                >

                                    <p
                                        x-text="
                                            selectedApproval.note
                                            || 'Tidak ada catatan.'
                                        "
                                    ></p>

                                </div>

                            </x-forms.section>

                        </div>

                        {{-- FOOTER --}}
                        <div
                            class="
                                flex items-center justify-end gap-3
                                border-t border-default
                                p-6
                            "
                        >

                            <button
                                type="button"
                                x-on:click="openModal('reject')"
                                class="
                                    rounded-2xl bg-red-500
                                    px-5 py-3 text-sm font-semibold
                                    text-white
                                "
                            >
                                Reject
                            </button>

                            <button
                                type="button"
                                x-on:click="openModal('revision')"
                                class="
                                    rounded-2xl bg-slate-200
                                    px-5 py-3 text-sm font-semibold
                                    dark:bg-slate-700
                                "
                            >
                                Revisi
                            </button>

                            <form
                                method="POST"
                                x-bind:action="selectedApproval?.approve_url"
                                x-on:submit="loading = true"
                            >

                                @csrf

                                <input
                                    type="hidden"
                                    name="id_rkh"
                                    x-bind:value="selectedApproval?.id"
                                >

                                <button
                                    type="submit"
                                    x-bind:disabled="loading"
                                    class="
                                        rounded-2xl bg-emerald-600
                                        px-5 py-3 text-sm font-semibold
                                        text-white
                                        disabled:cursor-not-allowed
                                        disabled:opacity-50
                                    "
                                >

                                    <span x-show="!loading">
                                        Approve
                                    </span>

                                    <span x-show="loading">
                                        Processing...
                                    </span>

                                </button>

                            </form>

                        </div>

                    </div>

                </template>

            </div>

            {{-- MODAL --}}
            <div
                x-show="modal.open"
                x-transition.opacity

                class="
                    fixed inset-0 z-[999]
                    flex items-center justify-center
                    bg-black/50 p-5
                "
            >

                <div
                    x-transition
                    x-on:click.outside="closeModal()"

                    class="
                        w-full max-w-lg
                        rounded-3xl bg-surface
                        p-6 shadow-2xl
                    "
                >

                    <div class="flex items-start justify-between">

                        <div>

                            <h2
                                class="text-2xl font-bold"

                                x-text="
                                    modal.type === 'reject'
                                    ? 'Reject RKH'
                                    : 'Revisi RKH'
                                "
                            ></h2>

                            <p class="mt-2 text-sm text-muted">
                                Berikan alasan untuk tindakan ini
                            </p>

                        </div>

                        <button
                            x-on:click="closeModal()"
                            class="text-muted"
                        >
                            ✕
                        </button>

                    </div>

                    <form
                        method="POST"

                        x-bind:action="
                            modal.type === 'reject'
                            ? selectedApproval?.reject_url
                            : selectedApproval?.revision_url
                        "

                        x-on:submit="loading = true"

                        class="mt-6 space-y-4"
                    >

                        @csrf

                        <input
                            type="hidden"
                            name="id_rkh"
                            x-bind:value="selectedApproval?.id"
                        >

                        <textarea
                            name="note"
                            required
                            rows="5"
                            placeholder="Masukkan catatan..."
                            class="
                                w-full rounded-2xl border border-default
                                bg-surface p-4 text-sm
                                focus:outline-none
                            "
                        ></textarea>

                        <div class="flex justify-end gap-3">

                            <button
                                type="button"
                                x-on:click="closeModal()"
                                class="
                                    rounded-2xl border border-default
                                    px-5 py-3 text-sm font-semibold
                                "
                            >
                                Batal
                            </button>

                            <button
                                type="submit"

                                x-bind:disabled="loading"

                                class="
                                    rounded-2xl px-5 py-3
                                    text-sm font-semibold text-white
                                    disabled:cursor-not-allowed
                                    disabled:opacity-50
                                "

                                x-bind:class="
                                    modal.type === 'reject'
                                    ? 'bg-red-500'
                                    : 'bg-blue-600'
                                "
                            >

                                <span x-show="!loading">

                                    <span
                                        x-text="
                                            modal.type === 'reject'
                                            ? 'Reject'
                                            : 'Kirim Revisi'
                                        "
                                    ></span>

                                </span>

                                <span x-show="loading">
                                    Processing...
                                </span>

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <script>

        function approvalWorkspace(payload) {

            const selectedApproval =

                payload.approvals.find(
                    item => item.uuid === payload.selected
                )

                ?? payload.approvals[0]

                ?? null;

            return {

                stats:
                    payload.stats,

                approvals:
                    payload.approvals,

                selectedApproval,

                history: [],

                loading: false,

                modal: {
                    open: false,
                    type: null,
                },

                async loadHistory(id) {

                    try {

                        const response =
                            await fetch(
                                `/supervisor/approval/history?id_rkh=${id}`
                            );

                        this.history =
                            await response.json();

                    } catch (error) {

                        console.error(error);
                    }
                },

                selectApproval(data) {

                    this.selectedApproval = data;

                    this.loadHistory(data.id);
                },

                openModal(type) {

                    this.modal.open = true;

                    this.modal.type = type;
                },

                closeModal() {

                    this.modal.open = false;

                    this.modal.type = null;

                    this.loading = false;
                },

                async startPolling() {

                    setInterval(async () => {

                        try {

                            const response = await fetch(

                                '{{ route('supervisor.approval.polling') }}',

                                {
                                    headers: {
                                        'X-Requested-With':
                                            'XMLHttpRequest'
                                    }
                                }
                            );

                            const result =
                                await response.json();

                            this.stats =
                                result.stats;

                            this.approvals =
                                result.approvals;

                            if (this.selectedApproval) {

                                const freshApproval =

                                    result.approvals.find(

                                        item =>

                                            item.uuid
                                            === this.selectedApproval.uuid
                                    );

                                if (freshApproval) {

                                    this.selectedApproval =
                                        freshApproval;
                                }

                                if (!freshApproval) {
                                    this.selectedApproval =
                                        result.approvals[0]
                                        ?? null;
                                }
                            }

                        } catch (error) {

                            console.error(error);
                        }

                    }, 10000);
                },
            }
        }

    </script>

</x-supervisor-layout>
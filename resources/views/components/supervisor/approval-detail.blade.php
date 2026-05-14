<div
    x-data="{
        status: 'pending_approval',

        confirmModal: false,
        confirmType: null,
        note: '',

        approve() {

            this.status = 'selesai'

            window.dispatchEvent(
                new CustomEvent('toast', {
                    detail: {
                        type: 'success',
                        message: 'RKH berhasil di-approve'
                    }
                })
            )

            setTimeout(() => {
                window.dispatchEvent(
                    new CustomEvent('close-fullscreen')
                )
            }, 500)
        },

        revisi() {

            this.status = 'jadwal_ulang'

            window.dispatchEvent(
                new CustomEvent('toast', {
                    detail: {
                        type: 'warning',
                        message: 'RKH dikembalikan untuk revisi'
                    }
                })
            )

            setTimeout(() => {
                window.dispatchEvent(
                    new CustomEvent('close-fullscreen')
                )
            }, 500)
        },

        reject() {

            this.status = 'list_merah'

            window.dispatchEvent(
                new CustomEvent('toast', {
                    detail: {
                        type: 'error',
                        message: 'RKH ditolak supervisor'
                    }
                })
            )

            setTimeout(() => {
                window.dispatchEvent(
                    new CustomEvent('close-fullscreen')
                )
            }, 500)
        }
    }"
>

    <x-modals.fullscreen
        name="approval-detail"
    >

        {{-- ===================================================== --}}
        {{-- Header Info --}}
        {{-- ===================================================== --}}

        <div class="space-y-6">

            <div
                class="
                    rounded-3xl border border-slate-200
                    bg-white p-6 shadow-soft
                    dark:border-slate-800 dark:bg-slate-900
                "
            >

                <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

                    {{-- Left --}}
                    <div class="space-y-4">

                        <div>

                            <h2 class="text-2xl font-bold">
                                PT Maju Bersama
                            </h2>

                            <p class="mt-1 text-slate-500 dark:text-slate-400">
                                Pengajuan RKH kunjungan nasabah
                            </p>

                        </div>

                        <div class="flex flex-wrap items-center gap-3">

                            <x-badges.status ::status="status" />

                            <div
                                class="
                                    rounded-2xl bg-slate-100
                                    px-4 py-2 text-sm
                                    dark:bg-slate-800
                                "
                            >
                                Sales: Aldo
                            </div>

                            <div
                                class="
                                    rounded-2xl bg-slate-100
                                    px-4 py-2 text-sm
                                    dark:bg-slate-800
                                "
                            >
                                14 Mei 2026 • 10:00
                            </div>

                        </div>

                    </div>

                    {{-- Right --}}
                    <div class="flex gap-3">

                        {{-- Approve --}}
                        <button
                            x-on:click="
                                confirmType = 'approve'
                                confirmModal = true
                            "

                            class="
                                rounded-2xl bg-emerald-600
                                px-5 py-3 text-sm font-semibold text-white
                                transition hover:bg-emerald-700
                            "
                        >
                            Approve
                        </button>

                        {{-- Revisi --}}
                        <button
                            x-on:click="
                                confirmType = 'revisi'
                                confirmModal = true
                            "

                            class="
                                rounded-2xl bg-amber-500
                                px-5 py-3 text-sm font-semibold text-white
                                transition hover:bg-amber-600
                            "
                        >
                            Revisi
                        </button>

                        {{-- Reject --}}
                        <button
                            x-on:click="
                                confirmType = 'reject'
                                confirmModal = true
                            "

                            class="
                                rounded-2xl bg-red-600
                                px-5 py-3 text-sm font-semibold text-white
                                transition hover:bg-red-700
                            "
                        >
                            Reject
                        </button>

                    </div>

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- Main Workspace --}}
            {{-- ===================================================== --}}

            <div class="grid gap-6 xl:grid-cols-12">

                {{-- LEFT --}}
                <div class="space-y-6 xl:col-span-8">

                    {{-- Informasi --}}
                    <x-ui.section-card
                        title="Informasi Kunjungan"
                        description="Data pengajuan RKH"
                    >

                        <div class="grid gap-4 lg:grid-cols-2">

                            <div>

                                <p class="text-sm text-slate-500">
                                    Nama Instansi
                                </p>

                                <h3 class="mt-1 font-semibold">
                                    PT Maju Bersama
                                </h3>

                            </div>

                            <div>

                                <p class="text-sm text-slate-500">
                                    PIC
                                </p>

                                <h3 class="mt-1 font-semibold">
                                    Budi Santoso
                                </h3>

                            </div>

                            <div>

                                <p class="text-sm text-slate-500">
                                    Jenis Kunjungan
                                </p>

                                <h3 class="mt-1 font-semibold">
                                    Follow Up
                                </h3>

                            </div>

                            <div>

                                <p class="text-sm text-slate-500">
                                    Lokasi
                                </p>

                                <h3 class="mt-1 font-semibold">
                                    Surakarta
                                </h3>

                            </div>

                        </div>

                    </x-ui.section-card>

                    {{-- Catatan --}}
                    <x-ui.section-card
                        title="Catatan Sales"
                        description="Keterangan tambahan dari sales"
                    >

                        <div
                            class="
                                rounded-2xl bg-slate-100
                                p-5 leading-relaxed
                                dark:bg-slate-800
                            "
                        >
                            Nasabah meminta simulasi kredit terbaru dan
                            follow up lanjutan minggu depan.
                        </div>

                    </x-ui.section-card>

                </div>

                {{-- RIGHT --}}
                <div class="space-y-6 xl:col-span-4">

                    {{-- Sales Info --}}
                    <x-ui.section-card
                        title="Sales Information"
                        description="Informasi sales"
                    >

                        <div class="flex items-center gap-4">

                            <div
                                class="
                                    flex h-16 w-16 items-center justify-center
                                    rounded-2xl bg-blue-100
                                    text-xl font-bold text-blue-700
                                    dark:bg-blue-500/20 dark:text-blue-300
                                "
                            >
                                A
                            </div>

                            <div>

                                <h3 class="font-semibold">
                                    Aldo
                                </h3>

                                <p class="text-sm text-slate-500">
                                    Staf Pemasar
                                </p>

                            </div>

                        </div>

                    </x-ui.section-card>

                    {{-- Activity --}}
                    <x-ui.section-card
                        title="Recent Activity"
                        description="Aktivitas terakhir sales"
                    >

                        <div class="space-y-4">

                            <x-timeline.item
                                title="Upload LKH"
                                time="30 menit lalu"
                                status="proses"
                            >
                                PT Makmur Jaya
                            </x-timeline.item>

                            <x-timeline.item
                                title="Create RKH"
                                time="1 jam lalu"
                                status="terjadwal"
                            >
                                PT Maju Bersama
                            </x-timeline.item>

                        </div>

                    </x-ui.section-card>

                </div>

            </div>

        </div>

    </x-modals.fullscreen>

    {{-- ===================================================== --}}
    {{-- Confirmation Modal --}}
    {{-- ===================================================== --}}

    <div
        x-show="confirmModal"
        x-transition.opacity
        class="fixed inset-0 z-[90] flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
    >

        <div
            x-show="confirmModal"
            x-transition
            class="
                w-full max-w-lg
                rounded-3xl border border-slate-200
                bg-white p-6 shadow-2xl
                dark:border-slate-800 dark:bg-slate-900
            "
        >

            {{-- Header --}}
            <div>

                <h2 class="text-2xl font-bold">

                    <span x-show="confirmType === 'approve'">
                        Approve RKH
                    </span>

                    <span x-show="confirmType === 'revisi'">
                        Revisi RKH
                    </span>

                    <span x-show="confirmType === 'reject'">
                        Reject RKH
                    </span>

                </h2>

                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">

                    <span x-show="confirmType === 'approve'">
                        Pastikan data pengajuan sudah sesuai.
                    </span>

                    <span x-show="confirmType === 'revisi'">
                        Berikan alasan revisi untuk sales.
                    </span>

                    <span x-show="confirmType === 'reject'">
                        Berikan alasan penolakan pengajuan.
                    </span>

                </p>

            </div>

            {{-- Notes --}}
            <div
                x-show="confirmType === 'revisi' || confirmType === 'reject'"
                class="mt-6"
            >

                <textarea
                    x-model="note"
                    rows="4"
                    placeholder="Tulis alasan..."
                    class="
                        w-full rounded-2xl border border-slate-200
                        bg-slate-50 px-4 py-3 text-sm
                        focus:outline-none focus:ring-2 focus:ring-blue-500
                        dark:border-slate-700 dark:bg-slate-800
                    "
                ></textarea>

            </div>

            {{-- Actions --}}
            <div class="mt-6 flex justify-end gap-3">

                {{-- Cancel --}}
                <button
                    x-on:click="
                        confirmModal = false
                        note = ''
                    "
                    class="
                        rounded-2xl border border-slate-200
                        px-5 py-3 text-sm font-semibold
                        transition hover:bg-slate-100
                        dark:border-slate-700 dark:hover:bg-slate-800
                    "
                >
                    Batal
                </button>

                {{-- Submit --}}
                <button

                    x-on:click="

                        if (confirmType === 'approve') {
                            approve()
                        }

                        if (confirmType === 'revisi') {

                            if (!note.trim()) {
                                return
                            }

                            revisi()
                        }

                        if (confirmType === 'reject') {

                            if (!note.trim()) {
                                return
                            }

                            reject()
                        }

                        confirmModal = false
                        note = ''
                    "

                    :class="{
                        'bg-emerald-600 hover:bg-emerald-700':
                            confirmType === 'approve',

                        'bg-amber-500 hover:bg-amber-600':
                            confirmType === 'revisi',

                        'bg-red-600 hover:bg-red-700':
                            confirmType === 'reject',
                    }"

                    class="
                        rounded-2xl px-5 py-3
                        text-sm font-semibold text-white
                        transition
                    "
                >

                    <span x-show="confirmType === 'approve'">
                        Approve
                    </span>

                    <span x-show="confirmType === 'revisi'">
                        Submit Revisi
                    </span>

                    <span x-show="confirmType === 'reject'">
                        Reject
                    </span>

                </button>

            </div>

        </div>

    </div>
</div>
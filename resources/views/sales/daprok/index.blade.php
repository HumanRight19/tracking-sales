{{-- Layout --}}
<x-app-layout>

    <div class="space-y-5 p-4 lg:p-6">

        {{-- Header --}}
        <x-ui.section-header
            title="Daprok"
            description="Kelola calon nasabah dan instansi"
        />

        {{-- Sticky Filter Area --}}
        <div class="sticky top-20 z-20 space-y-3 bg-slate-50/80 pb-2 backdrop-blur-xl dark:bg-slate-950/80">

            {{-- Search --}}
            <x-forms.search
                placeholder="Cari nama instansi..."
            />

            {{-- Filter --}}
            <div class="flex items-center gap-3">

                <div class="flex-1">

                    <select
                        class="
                            w-full rounded-2xl border border-slate-200
                            bg-white px-4 py-3 text-sm font-medium
                            shadow-soft
                            dark:border-slate-700 dark:bg-slate-900
                        "
                    >
                        <option>Semua Status</option>
                        <option>Active</option>
                        <option>Closing</option>
                        <option>List Merah</option>
                        <option>Hot</option>
                        <option>Warm</option>
                        <option>Cold</option>
                    </select>

                </div>

            </div>

        </div>

        {{-- Daprok List --}}
        <div class="min-w-0 space-y-4 overflow-hidden">

            <x-cards.daprok-card />

            <x-cards.daprok-card />

            <x-cards.daprok-card />
            <div class="h-24"></div>

        </div>

    </div>

</x-app-layout>



{{-- Action Daprok --}}
<x-modals.bottom-sheet name="daprok-action">

    <div class="space-y-2">

        {{-- Header --}}
        <div class="mb-5">

            <h2 class="text-xl font-bold">
                Aksi Daprok
            </h2>

            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Pilih tindakan yang ingin dilakukan
            </p>

        </div>

        {{-- Detail --}}
            <x-ui.action-sheet-item
                icon="eye"

                x-on:click="
                    window.dispatchEvent(
                        new CustomEvent('close-sheet')
                    )

                    setTimeout(() => {

                        window.dispatchEvent(
                            new CustomEvent(
                                'open-fullscreen',
                                {
                                    detail: 'daprok-detail'
                                }
                            )
                        )

                    }, 250)
                "
            >
            <x-slot:description>
                Lihat detail dan histori follow up
            </x-slot:description>

            Detail Daprok
        </x-ui.action-sheet-item>

        {{-- Buat RKH --}}
        <x-ui.action-sheet-item
            icon="calendar-days"
        >
            <x-slot:description>
                Jadwalkan kunjungan baru
            </x-slot:description>

            Buat RKH
        </x-ui.action-sheet-item>

        {{-- Edit --}}
        <x-ui.action-sheet-item
            icon="pencil-square"
        >
            <x-slot:description>
                Ubah data instansi
            </x-slot:description>

            Edit Daprok
        </x-ui.action-sheet-item>

        {{-- Histori --}}
        <x-ui.action-sheet-item
            icon="clock"
        >
            <x-slot:description>
                Lihat aktivitas dan timeline
            </x-slot:description>

            Histori Aktivitas
        </x-ui.action-sheet-item>

        {{-- Delete --}}
        <x-ui.action-sheet-item
            icon="trash"
            danger="true"
        >
            <x-slot:description>
                Hapus data daprok permanen
            </x-slot:description>

            Hapus Daprok
        </x-ui.action-sheet-item>

        {{-- Close --}}
        <div class="pt-4">

            <x-ui.button
                variant="secondary"
                class="w-full"
                x-on:click="$dispatch('close-sheet')"
            >
                Tutup
            </x-ui.button>

        </div>

    </div>

</x-modals.bottom-sheet>


{{-- Detail Daprok --}}
<x-modals.fullscreen
    name="daprok-detail"
>

    <x-slot:title>
        PT Maju Bersama
    </x-slot:title>

    <x-slot:description>
        Histori follow up dan aktivitas
    </x-slot:description>

    <div class="space-y-6">

        {{-- Informasi --}}
        <x-forms.section
            title="Informasi Instansi"
            description="Data utama daprok"
        >

            <div class="grid grid-cols-2 gap-3">

                <div class="rounded-2xl bg-slate-100 p-4 dark:bg-slate-800">

                    <p class="text-xs text-slate-500">
                        Kategori
                    </p>

                    <div class="mt-2">

                        <x-badges.status status="hot" />

                    </div>

                </div>

                <div class="rounded-2xl bg-slate-100 p-4 dark:bg-slate-800">

                    <p class="text-xs text-slate-500">
                        Follow Up
                    </p>

                    <h3 class="mt-2 text-lg font-bold">
                        FU 1
                    </h3>

                </div>

            </div>

        </x-forms.section>

        {{-- Chain --}}
        <x-forms.section
            title="Chain Follow Up"
            description="Progress aktivitas nasabah"
        >

            <div class="flex items-center gap-2 overflow-x-auto">

                <div class="rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white">
                    Initial
                </div>

                <div class="h-1 w-8 rounded-full bg-blue-300"></div>

                <div class="rounded-full bg-amber-500 px-4 py-2 text-sm font-semibold text-white">
                    FU1
                </div>

            </div>

        </x-forms.section>

        {{-- Timeline --}}
        <x-forms.section
            title="Timeline Aktivitas"
            description="Riwayat RKH & LKH"
        >

            <div>

                <x-timeline.item
                    title="RKH Dibuat"
                    time="13 Mei 2026 • 08:30"
                    status="terjadwal"
                >

                    Sales membuat jadwal kunjungan baru.

                </x-timeline.item>

                <x-timeline.item
                    title="LKH Diisi"
                    time="13 Mei 2026 • 10:45"
                    status="proses"
                >

                    Aktivitas kunjungan telah dilakukan.

                </x-timeline.item>

                <x-timeline.item
                    title="Follow Up Dibuat"
                    time="13 Mei 2026 • 11:00"
                    status="selesai"
                >

                    Sistem membuat RKH follow up otomatis.

                </x-timeline.item>

            </div>

        </x-forms.section>

    </div>

</x-modals.fullscreen>



{{-- Floating Action Button (FAB) --}}
<x-ui.fab
    icon="plus"
    x-on:click="$dispatch('open-sheet', 'create-daprok-sheet')"
/>

<x-modals.bottom-sheet
    name="create-daprok-sheet"
>

    <div class="space-y-4">

        <div>

            <h2 class="text-xl font-bold">
                Tambah Daprok
            </h2>

            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Pilih metode penambahan data
            </p>

        </div>

        {{-- Manual --}}
        <x-ui.action-sheet-item
            icon="pencil-square"
        >

            <x-slot:description>
                Input data instansi secara manual
            </x-slot:description>

            Tambah Manual

        </x-ui.action-sheet-item>

        {{-- Import --}}
        <x-ui.action-sheet-item
            icon="document-arrow-up"
        >

            <x-slot:description>
                Upload data dari file excel
            </x-slot:description>

            Import Excel

        </x-ui.action-sheet-item>

        {{-- Scan --}}
        <x-ui.action-sheet-item
            icon="qr-code"
        >

            <x-slot:description>
                Scan data nasabah
            </x-slot:description>

            Scan Data

        </x-ui.action-sheet-item>

        <div class="pt-4">

            <x-ui.button
                variant="secondary"
                class="w-full"
                x-on:click="$dispatch('close-sheet')"
            >
                Tutup
            </x-ui.button>

        </div>

    </div>

</x-modals.bottom-sheet>
<x-app-layout>

    <div class="space-y-6 p-4 lg:p-6">

        {{-- Welcome --}}
        <section>

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Selamat datang
                    </p>

                    <h1 class="mt-1 text-2xl font-bold">
                        {{ auth()->user()?->nama_user ?? auth()->user()?->name }}
                    </h1>
                </div>

                <div class="rounded-2xl bg-blue-100 px-4 py-3 dark:bg-blue-500/20">
                    <p class="text-sm font-semibold text-blue-700 dark:text-blue-300">
                        Sales Active
                    </p>
                </div>

            </div>

        </section>

        {{-- GPS Status --}}
        <section>

            <x-ui.section-header
                title="Status GPS"
                description="Validasi lokasi perangkat"
            />

            <x-cards.app-card>

                <div class="flex items-center gap-4">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 dark:bg-emerald-500/20">

                        <x-heroicon-o-map-pin class="h-7 w-7 text-emerald-600 dark:text-emerald-300" />

                    </div>

                    <div class="flex-1">

                        <div class="flex items-center gap-2">

                            <h3 class="font-semibold">
                                Lokasi Aktif
                            </h3>

                            <x-badges.status status="selesai" />

                        </div>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Akurasi GPS 8 meter
                        </p>

                    </div>

                </div>

            </x-cards.app-card>

        </section>

        {{-- Reminder --}}
        <section>

            <x-ui.section-header
                title="Reminder"
                description="Aktivitas yang perlu diperhatikan"
            />

            <div class="grid gap-4 lg:grid-cols-3">

                <x-cards.app-card>

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500">
                                Overdue
                            </p>

                            <h3 class="mt-2 text-3xl font-bold text-red-600">
                                2
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-red-100 p-4 dark:bg-red-500/20">

                            <x-heroicon-o-exclamation-triangle class="h-6 w-6 text-red-600 dark:text-red-300" />

                        </div>

                    </div>

                </x-cards.app-card>

                <x-cards.app-card>

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500">
                                Follow Up
                            </p>

                            <h3 class="mt-2 text-3xl font-bold text-blue-600">
                                3
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-blue-100 p-4 dark:bg-blue-500/20">

                            <x-heroicon-o-arrow-path class="h-6 w-6 text-blue-600 dark:text-blue-300" />

                        </div>

                    </div>

                </x-cards.app-card>

                <x-cards.app-card>

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500">
                                Jadwal Ulang
                            </p>

                            <h3 class="mt-2 text-3xl font-bold text-orange-600">
                                1
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-orange-100 p-4 dark:bg-orange-500/20">

                            <x-heroicon-o-calendar-days class="h-6 w-6 text-orange-600 dark:text-orange-300" />

                        </div>

                    </div>

                </x-cards.app-card>

            </div>

        </section>

        {{-- Today Focus --}}
        <section>

            <x-ui.section-header
                title="Today Focus"
                description="Prioritas pekerjaan saat ini"
            />

            <x-cards.app-card class="overflow-hidden">

                <div class="flex items-center justify-between">

                    <div>

                        <x-badges.status status="proses" />

                        <h3 class="mt-3 text-xl font-bold">
                            PT Maju Bersama
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Follow Up ke-1
                        </p>

                    </div>

                    <div class="hidden lg:block">

                        <div class="rounded-2xl bg-amber-100 p-5 dark:bg-amber-500/20">

                            <x-heroicon-o-briefcase class="h-8 w-8 text-amber-600 dark:text-amber-300" />

                        </div>

                    </div>

                </div>

                <div class="mt-5">

                    <div class="h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">

                        <div class="h-full w-1/2 rounded-full bg-amber-500"></div>

                    </div>

                </div>

                <div class="mt-5 flex gap-3">

                    <x-ui.button class="flex-1">
                        Isi LKH
                    </x-ui.button>

                    <x-ui.button variant="secondary">
                        Detail
                    </x-ui.button>

                </div>

            </x-cards.app-card>

        </section>

        {{-- Jadwal Hari Ini --}}
        <section>

            <x-ui.section-header
                title="Jadwal Hari Ini"
                description="Planning kunjungan hari ini"
            />

            <div class="space-y-4">

                <x-cards.app-card>

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex-1">

                            <div class="flex items-center gap-2">

                                <x-badges.status status="terjadwal" />

                                <span class="text-sm text-slate-500">
                                    09:00 WIB
                                </span>

                            </div>

                            <h3 class="mt-3 text-lg font-bold">
                                PT Sejahtera Abadi
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Follow Up ke-2
                            </p>

                            <div class="mt-4 flex flex-wrap gap-2">

                                <div class="rounded-xl bg-slate-100 px-3 py-2 text-xs dark:bg-slate-800">
                                    Survey Lokasi
                                </div>

                                <div class="rounded-xl bg-slate-100 px-3 py-2 text-xs dark:bg-slate-800">
                                    Estimasi 12 Prospek
                                </div>

                            </div>

                        </div>

                        <div class="flex flex-col gap-2">

                            <x-ui.button>
                                Isi LKH
                            </x-ui.button>

                            <x-ui.button variant="secondary">
                                Detail
                            </x-ui.button>

                        </div>

                    </div>

                </x-cards.app-card>

            </div>

        </section>

    </div>

    {{-- Floating Action Button --}}
    <x-ui.fab
        x-on:click="$dispatch('open-sheet', 'quick-action')"
    />

    {{-- Bottom Sheet --}}
    <x-modals.bottom-sheet name="quick-action">

        <div class="space-y-5">

            <div>

                <h2 class="text-xl font-bold">
                    Quick Action
                </h2>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Pilih aktivitas yang ingin dilakukan
                </p>

            </div>

            <div class="grid gap-3">

                <button class="flex items-center gap-4 rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">

                    <div class="rounded-2xl bg-blue-100 p-3 dark:bg-blue-500/20">

                        <x-heroicon-o-calendar-days class="h-6 w-6 text-blue-600 dark:text-blue-300" />

                    </div>

                    <div class="text-left">

                        <h3 class="font-semibold">
                            Buat RKH
                        </h3>

                        <p class="text-sm text-slate-500">
                            Jadwalkan kunjungan baru
                        </p>

                    </div>

                </button>

                <button class="flex items-center gap-4 rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">

                    <div class="rounded-2xl bg-emerald-100 p-3 dark:bg-emerald-500/20">

                        <x-heroicon-o-building-office class="h-6 w-6 text-emerald-600 dark:text-emerald-300" />

                    </div>

                    <div class="text-left">

                        <h3 class="font-semibold">
                            Tambah Daprok
                        </h3>

                        <p class="text-sm text-slate-500">
                            Tambah calon nasabah baru
                        </p>

                    </div>

                </button>

                <button class="flex items-center gap-4 rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">

                    <div class="rounded-2xl bg-amber-100 p-3 dark:bg-amber-500/20">

                        <x-heroicon-o-clock class="h-6 w-6 text-amber-600 dark:text-amber-300" />

                    </div>

                    <div class="text-left">

                        <h3 class="font-semibold">
                            Follow Up
                        </h3>

                        <p class="text-sm text-slate-500">
                            Lanjutkan aktivitas follow up
                        </p>

                    </div>

                </button>

            </div>

            <x-ui.button
                variant="secondary"
                class="w-full"
                x-on:click="$dispatch('close-sheet')"
            >
                Tutup
            </x-ui.button>

        </div>

    </x-modals.bottom-sheet>

</x-app-layout>



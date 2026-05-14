<x-modals.bottom-sheet
    name="reschedule-rkh-sheet"
>

    <div class="space-y-5">

        {{-- Header --}}
        <div>

            <h2 class="text-xl font-bold">
                Reschedule RKH
            </h2>

            <p
                class="
                    mt-1 text-sm
                    text-slate-500 dark:text-slate-400
                "
            >
                Ajukan perubahan jadwal kunjungan
            </p>

        </div>

        {{-- Old Date --}}
        <div
            class="
                rounded-2xl
                bg-slate-100
                p-4
                dark:bg-slate-800
            "
        >

            <p class="text-xs text-slate-500">
                Jadwal Lama
            </p>

            <h3 class="mt-2 text-sm font-bold">
                15 Mei 2026 • 10:30 WIB
            </h3>

        </div>

        {{-- New Date --}}
        <div>

            <label class="text-sm font-semibold">
                Jadwal Baru
            </label>

            <input
                type="datetime-local"
                class="
                    mt-2 w-full rounded-2xl
                    border border-slate-200
                    bg-white px-4 py-4
                    text-sm
                    dark:border-slate-700
                    dark:bg-slate-900
                "
            />

        </div>

        {{-- Reason --}}
        <div>

            <label class="text-sm font-semibold">
                Alasan Reschedule
            </label>

            <textarea
                rows="4"
                class="
                    mt-2 w-full rounded-2xl
                    border border-slate-200
                    bg-white px-4 py-4
                    text-sm
                    dark:border-slate-700
                    dark:bg-slate-900
                "
            ></textarea>

        </div>

        {{-- Warning --}}
        <div
            class="
                rounded-2xl
                border border-orange-200
                bg-orange-50
                p-4
                dark:border-orange-500/20
                dark:bg-orange-500/10
            "
        >

            <div class="flex gap-3">

                <x-heroicon-o-exclamation-triangle
                    class="h-5 w-5 text-orange-500"
                />

                <div>

                    <p
                        class="
                            text-sm font-semibold
                            text-orange-700
                            dark:text-orange-300
                        "
                    >
                        Approval Supervisor Diperlukan
                    </p>

                    <p
                        class="
                            mt-1 text-sm
                            text-orange-600
                            dark:text-orange-400
                        "
                    >
                        Jadwal ulang akan masuk kembali
                        ke proses approval supervisor.
                    </p>

                </div>

            </div>

        </div>

        {{-- Footer --}}
        <div class="flex gap-3 pt-2">

            <button

                x-on:click="$dispatch('close-sheet')"

                class="
                    flex-1 rounded-2xl
                    border border-slate-200
                    px-4 py-4
                    text-sm font-semibold
                    dark:border-slate-700
                "
            >
                Batal
            </button>

            <button
                class="
                    flex-1 rounded-2xl
                    bg-primary
                    px-4 py-4
                    text-sm font-semibold text-white
                "
            >
                Submit Reschedule
            </button>

        </div>

    </div>

</x-modals.bottom-sheet>
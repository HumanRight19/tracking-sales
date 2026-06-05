<x-ui.section-card
    title="Conversion Rate"
    description="Performa konversi aktivitas sales"
>

    {{-- LOADING --}}
    <template x-if="loading.kpi">

        <div class="space-y-6">

            <div
                class="
                    h-24 rounded-3xl
                    bg-slate-200
                    animate-pulse
                    dark:bg-slate-800
                "
            ></div>

            <div
                class="
                    h-3 rounded-full
                    bg-slate-200
                    animate-pulse
                    dark:bg-slate-800
                "
            ></div>

            <div class="grid grid-cols-3 gap-4">

                <template x-for="i in 3" :key="i">

                    <div
                        class="
                            h-24 rounded-2xl
                            bg-slate-200
                            animate-pulse
                            dark:bg-slate-800
                        "
                    ></div>

                </template>

            </div>

        </div>

    </template>

    {{-- CONTENT --}}
    <template x-if="!loading.kpi">

        <div class="space-y-6">

            {{-- Main Percentage --}}
            <div class="flex items-end justify-between gap-4">

                <div>

                    <h3
                        class="
                            text-5xl font-bold
                            tracking-tight
                        "
                    >

                        <span
                            x-text="kpi.conversion_rate"
                        ></span>%

                    </h3>

                    <p class="mt-2 text-sm text-muted">
                        rata-rata closing visit
                    </p>

                </div>

                {{-- Badge --}}
                <div
                    class="
                        inline-flex items-center gap-2
                        rounded-full
                        bg-emerald-100
                        px-3 py-1
                        text-xs font-bold
                        text-emerald-700
                        dark:bg-emerald-500/20
                        dark:text-emerald-300
                    "
                >

                    <x-heroicon-o-arrow-trending-up
                        class="h-4 w-4"
                    />

                    +8.2%

                </div>

            </div>

            {{-- Progress --}}
            <div>

                <div
                    class="
                        h-3 overflow-hidden
                        rounded-full
                        bg-slate-200
                        dark:bg-slate-700
                    "
                >

                    <div
                        class="
                            h-full rounded-full
                            bg-emerald-500
                            transition-all duration-700
                        "
                        x-bind:style="`
                            width: ${kpi.conversion_rate}%
                        `"
                    ></div>

                </div>

            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-3 gap-4">

                <div
                    class="
                        rounded-2xl
                        bg-slate-100 p-4
                        dark:bg-slate-800
                    "
                >

                    <p class="text-xs text-muted">
                        Visit
                    </p>

                    <h4
                        class="mt-2 text-xl font-bold"
                        x-text="kpi.today_visits"
                    ></h4>

                </div>

                <div
                    class="
                        rounded-2xl
                        bg-slate-100 p-4
                        dark:bg-slate-800
                    "
                >

                    <p class="text-xs text-muted">
                        Closing
                    </p>

                    <h4
                        class="mt-2 text-xl font-bold"
                        x-text="kpi.monthly_closing"
                    ></h4>

                </div>

                <div
                    class="
                        rounded-2xl
                        bg-slate-100 p-4
                        dark:bg-slate-800
                    "
                >

                    <p class="text-xs text-muted">
                        Pending
                    </p>

                    <h4
                        class="mt-2 text-xl font-bold"
                        x-text="kpi.pending_approval"
                    ></h4>

                </div>

            </div>

        </div>

    </template>

</x-ui.section-card>
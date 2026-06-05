<x-ui.section-card
    title="Monthly Target"
    description="Pencapaian target bulanan sales"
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
                    h-4 rounded-full
                    bg-slate-200
                    animate-pulse
                    dark:bg-slate-800
                "
            ></div>

            <div class="space-y-3">

                <template x-for="i in 2" :key="i">

                    <div
                        class="
                            h-10 rounded-2xl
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

            {{-- Header --}}
            <div class="flex items-end justify-between">

                <div>

                    <h3
                        class="
                            text-5xl font-bold
                            tracking-tight
                        "
                    >

                        <span
                            x-text="kpi.monthly_target"
                        ></span>%

                    </h3>

                    <p class="mt-2 text-sm text-muted">
                        progress target bulan ini
                    </p>

                </div>

                <div
                    class="
                        rounded-2xl
                        bg-primary/10
                        px-4 py-2
                        text-sm font-semibold
                        text-primary
                    "
                >

                    ON TRACK

                </div>

            </div>

            {{-- Progress --}}
            <div>

                <div
                    class="
                        h-4 overflow-hidden
                        rounded-full
                        bg-slate-200
                        dark:bg-slate-700
                    "
                >

                    <div
                        class="
                            h-full rounded-full
                            bg-primary
                            transition-all duration-700
                        "
                        x-bind:style="`
                            width: ${kpi.monthly_target}%
                        `"
                    ></div>

                </div>

            </div>

            {{-- Detail --}}
            <div class="space-y-3">

                <div
                    class="
                        flex items-center
                        justify-between
                        text-sm
                    "
                >

                    <p class="text-muted">
                        Closing Saat Ini
                    </p>

                    <p
                        class="font-semibold"
                        x-text="kpi.monthly_closing"
                    ></p>

                </div>

                <div
                    class="
                        flex items-center
                        justify-between
                        text-sm
                    "
                >

                    <p class="text-muted">
                        Target Bulanan
                    </p>

                    <p
                        class="font-semibold"
                        x-text="kpi.target_total"
                    ></p>

                </div>

            </div>

        </div>

    </template>

</x-ui.section-card>
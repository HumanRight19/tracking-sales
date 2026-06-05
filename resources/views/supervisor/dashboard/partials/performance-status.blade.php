<x-ui.section-card
    title="Performance Status"
    description="Ringkasan performa tim sales"
>

    {{-- LOADING --}}
    <template x-if="loading.kpi">

        <div class="space-y-5">

            <template x-for="i in 3" :key="i">

                <div class="space-y-2">

                    <div
                        class="
                            h-5 rounded-xl
                            bg-slate-200
                            animate-pulse
                            dark:bg-slate-800
                        "
                    ></div>

                    <div
                        class="
                            h-2 rounded-full
                            bg-slate-200
                            animate-pulse
                            dark:bg-slate-800
                        "
                    ></div>

                </div>

            </template>

        </div>

    </template>

    {{-- CONTENT --}}
    <template x-if="!loading.kpi">

        <div class="space-y-5">

            {{-- Excellent --}}
            <div>

                <div class="mb-2 flex items-center justify-between">

                    <p class="text-sm font-medium">
                        Excellent
                    </p>

                    <p
                        class="
                            text-sm font-semibold
                            text-emerald-600
                        "
                        x-text="kpi.performance.excellent"
                    ></p>

                </div>

                <div
                    class="
                        h-2 overflow-hidden
                        rounded-full
                        bg-slate-200
                        dark:bg-slate-700
                    "
                >

                    <div
                        class="
                            h-full rounded-full
                            bg-emerald-500
                        "
                        x-bind:style="`
                            width: ${kpi.performance.excellent}%
                        `"
                    ></div>

                </div>

            </div>

            {{-- Good --}}
            <div>

                <div class="mb-2 flex items-center justify-between">

                    <p class="text-sm font-medium">
                        Good
                    </p>

                    <p
                        class="
                            text-sm font-semibold
                            text-blue-600
                        "
                        x-text="kpi.performance.good"
                    ></p>

                </div>

                <div
                    class="
                        h-2 overflow-hidden
                        rounded-full
                        bg-slate-200
                        dark:bg-slate-700
                    "
                >

                    <div
                        class="
                            h-full rounded-full
                            bg-blue-500
                        "
                        x-bind:style="`
                            width: ${kpi.performance.good}%
                        `"
                    ></div>

                </div>

            </div>

            {{-- Need Improvement --}}
            <div>

                <div class="mb-2 flex items-center justify-between">

                    <p class="text-sm font-medium">
                        Need Improvement
                    </p>

                    <p
                        class="
                            text-sm font-semibold
                            text-amber-600
                        "
                        x-text="kpi.performance.need_improvement"
                    ></p>

                </div>

                <div
                    class="
                        h-2 overflow-hidden
                        rounded-full
                        bg-slate-200
                        dark:bg-slate-700
                    "
                >

                    <div
                        class="
                            h-full rounded-full
                            bg-amber-500
                        "
                        x-bind:style="`
                            width: ${kpi.performance.need_improvement}%
                        `"
                    ></div>

                </div>

            </div>

        </div>

    </template>

</x-ui.section-card>
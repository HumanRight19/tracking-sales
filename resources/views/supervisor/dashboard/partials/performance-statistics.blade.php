<div id="performance-statistics-section">

    <x-ui.section-card
        title="Performance Statistics"
        description="Ringkasan performa aktivitas sales"
    >

        <div class="space-y-5">

            {{-- Top Statistics --}}
            <div class="grid gap-4 sm:grid-cols-2">

                {{-- Conversion --}}
                <div
                    class="
                        rounded-3xl border border-default
                        bg-surface-secondary p-5
                    "
                >

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-muted">
                                Conversion Rate
                            </p>

                            <h3
                                class="mt-3 text-3xl font-bold"
                                x-text="kpi.conversion_rate + '%'"
                            ></h3>

                        </div>

                        <div
                            class="
                                flex h-12 w-12 items-center
                                justify-center rounded-2xl
                                bg-emerald-500/10
                                text-emerald-500
                            "
                        >

                            <x-heroicon-o-chart-bar
                                class="h-6 w-6"
                            />

                        </div>

                    </div>

                </div>

                {{-- Target Achievement --}}
                <div
                    class="
                        rounded-3xl border border-default
                        bg-surface-secondary p-5
                    "
                >

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-muted">
                                Target Achievement
                            </p>

                            <h3
                                class="mt-3 text-3xl font-bold"
                                x-text="kpi.target_achievement + '%'"
                            ></h3>

                        </div>

                        <div
                            class="
                                flex h-12 w-12 items-center
                                justify-center rounded-2xl
                                bg-blue-500/10
                                text-blue-500
                            "
                        >

                            <x-heroicon-o-trophy
                                class="h-6 w-6"
                            />

                        </div>

                    </div>

                </div>

            </div>

            {{-- Progress --}}
            <div class="space-y-4">

                {{-- Monthly Visits --}}
                <div>

                    <div
                        class="
                            mb-2 flex items-center
                            justify-between
                        "
                    >

                        <p class="text-sm font-medium">
                            Monthly Visits
                        </p>

                        <p
                            class="text-sm text-muted"
                            x-text="kpi.monthly_visits + ' visits'"
                        ></p>

                    </div>

                    <div
                        class="
                            h-3 overflow-hidden rounded-full
                            bg-slate-200 dark:bg-slate-800
                        "
                    >

                        <div
                            class="
                                h-full rounded-full
                                bg-primary transition-all
                            "
                            x-bind:style="
                                `width: ${kpi.monthly_visit_progress}%`
                            "
                        ></div>

                    </div>

                </div>

                {{-- Closing Progress --}}
                <div>

                    <div
                        class="
                            mb-2 flex items-center
                            justify-between
                        "
                    >

                        <p class="text-sm font-medium">
                            Closing Progress
                        </p>

                        <p
                            class="text-sm text-muted"
                            x-text="kpi.monthly_closing + ' closing'"
                        ></p>

                    </div>

                    <div
                        class="
                            h-3 overflow-hidden rounded-full
                            bg-slate-200 dark:bg-slate-800
                        "
                    >

                        <div
                            class="
                                h-full rounded-full
                                bg-emerald-500 transition-all
                            "
                            x-bind:style="
                                `width: ${kpi.closing_progress}%`
                            "
                        ></div>

                    </div>

                </div>

            </div>

        </div>

    </x-ui.section-card>

</div>
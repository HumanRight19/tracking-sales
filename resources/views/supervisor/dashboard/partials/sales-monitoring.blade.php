<div>

    <x-ui.section-card
        title="Sales Monitoring"
        description="Aktivitas seluruh sales"
    >

        {{-- LOADING --}}
        <template x-if="loading.monitoring">

            <div class="grid gap-4 lg:grid-cols-2">

                <template x-for="i in 4" :key="i">

                    <div
                        class="
                            h-40 rounded-3xl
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
        <template x-if="!loading.monitoring">

            <div>

                <template
                    x-if="salesMonitoring.length > 0"
                >

                    <div class="grid gap-4 lg:grid-cols-2">

                        <template
                            x-for="item in salesMonitoring"
                            :key="item.id"
                        >

                            <div
                                class="
                                    rounded-3xl border border-slate-200
                                    bg-white p-5 shadow-soft
                                    transition hover:-translate-y-1
                                    hover:shadow-xl
                                    dark:border-slate-800
                                    dark:bg-slate-900
                                "
                            >

                                {{-- Header --}}
                                <div
                                    class="
                                        flex items-start
                                        justify-between gap-4
                                    "
                                >

                                    <div class="min-w-0">

                                        <h3
                                            class="truncate font-semibold"
                                            x-text="item.sales_name"
                                        ></h3>

                                        <p
                                            class="
                                                truncate text-sm
                                                text-slate-500
                                                dark:text-slate-400
                                            "
                                            x-text="item.daprok_name"
                                        ></p>

                                    </div>

                                    <span

                                        class="
                                            inline-flex items-center
                                            rounded-xl
                                            px-3 py-1
                                            text-xs font-semibold
                                        "

                                        :class="
                                            item.is_validated
                                                ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300'
                                                : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300'
                                        "

                                        x-text="
                                            item.is_validated
                                                ? 'Validated'
                                                : 'Pending'
                                        "

                                    ></span>

                                </div>

                                {{-- Metrics --}}
                                <div
                                    class="
                                        mt-5
                                        grid grid-cols-2 gap-3
                                    "
                                >

                                    <div
                                        class="
                                            rounded-2xl
                                            bg-slate-100 p-3
                                            dark:bg-slate-800
                                        "
                                    >

                                        <p
                                            class="
                                                text-xs
                                                text-slate-500
                                            "
                                        >
                                            Prospek
                                        </p>

                                        <h4
                                            class="
                                                mt-1
                                                text-lg font-bold
                                            "
                                            x-text="
                                                item.jumlah_prospek ?? 0
                                            "
                                        ></h4>

                                    </div>

                                    <div
                                        class="
                                            rounded-2xl
                                            bg-slate-100 p-3
                                            dark:bg-slate-800
                                        "
                                    >

                                        <p
                                            class="
                                                text-xs
                                                text-slate-500
                                            "
                                        >
                                            Booking
                                        </p>

                                        <h4
                                            class="
                                                mt-1
                                                text-lg font-bold
                                            "
                                            x-text="
                                                new Intl.NumberFormat(
                                                    'id-ID'
                                                ).format(
                                                    item.estimasi_booking_rp ?? 0
                                                )
                                            "
                                        ></h4>

                                    </div>

                                </div>

                                {{-- Footer --}}
                                <div
                                    class="
                                        mt-5 rounded-2xl
                                        bg-slate-100
                                        px-4 py-3
                                        dark:bg-slate-800
                                    "
                                >

                                    <div
                                        class="
                                            space-y-2
                                            text-sm
                                        "
                                    >

                                        <div
                                            class="
                                                flex
                                                justify-between
                                            "
                                        >

                                            <span
                                                class="
                                                    text-slate-500
                                                "
                                            >
                                                Visited
                                            </span>

                                            <span
                                                class="font-medium"
                                                x-text="item.visited_at"
                                            ></span>

                                        </div>

                                        <div
                                            class="
                                                flex
                                                justify-between
                                            "
                                        >

                                            <span
                                                class="
                                                    text-slate-500
                                                "
                                            >
                                                Submitted
                                            </span>

                                            <span
                                                class="font-medium"
                                                x-text="item.submitted_at"
                                            ></span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </template>

                    </div>

                </template>

                <template
                    x-if="salesMonitoring.length === 0"
                >

                    <x-ui.empty-state
                        icon="users"
                        title="Belum Ada Data Sales"
                        description="Data monitoring sales akan muncul setelah aktivitas sales mulai tercatat di sistem."
                    />

                </template>

            </div>

        </template>

    </x-ui.section-card>

</div>
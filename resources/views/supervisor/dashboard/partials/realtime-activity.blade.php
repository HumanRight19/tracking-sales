<div>

    <x-ui.section-card
        title="Realtime Activity"
        description="Aktivitas terbaru seluruh sales"
    >

        {{-- LOADING --}}
        <template x-if="loading.activities">

            <div class="space-y-3">

                <template x-for="i in 6" :key="i">

                    <div
                        class="
                            h-24 rounded-3xl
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
        <template x-if="!loading.activities">

            <div
                class="
                    max-h-[700px]
                    space-y-1
                    overflow-y-auto
                    pr-2
                "
            >

                <template
                    x-for="activity in activities"
                    :key="activity.id"
                >

                    <x-supervisor.activity-item>

                        <div
                            class="
                                flex items-start
                                justify-between gap-3
                            "
                        >

                            <div>

                                <h3
                                    class="text-sm font-semibold"
                                    x-text="activity.title"
                                ></h3>

                                <p
                                    class="
                                        mt-1 text-sm text-muted
                                    "
                                    x-text="activity.description"
                                ></p>

                            </div>

                            <p
                                class="
                                    whitespace-nowrap
                                    text-xs text-muted
                                "
                                x-text="activity.time"
                            ></p>

                        </div>

                    </x-supervisor.activity-item>

                </template>

                <template
                    x-if="activities.length === 0"
                >

                    <x-ui.empty-state
                        title="Belum ada aktivitas"
                        description="Aktivitas sales akan muncul di sini"
                    />

                </template>

            </div>

        </template>

    </x-ui.section-card>

</div>
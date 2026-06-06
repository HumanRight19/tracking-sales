@props([
    'timeline' => []
])

<div
    class="
        rounded-3xl
        border
        border-default
        bg-surface
        shadow-soft
    "
>

    <div
        class="
            border-b
            border-default
            p-6
        "
    >

        <h2
            class="
                text-lg
                font-semibold
            "
        >
            Timeline Follow Up
        </h2>

    </div>

    <div
        class="
            p-6
        "
    >

        @if(count($timeline))

            <div
                class="
                    relative
                    space-y-6
                "
            >

                @foreach($timeline as $item)

                    <div
                        class="
                            flex
                            gap-4
                        "
                    >

                        <div
                            class="
                                mt-1
                                h-3
                                w-3
                                rounded-full
                                bg-primary
                                shrink-0
                            "
                        >
                        </div>

                        <div class="flex-1">

                            <div
                                class="
                                    flex
                                    items-center
                                    justify-between
                                "
                            >

                                <div
                                    class="
                                        font-medium
                                    "
                                >

                                    FU {{ $item['level_follow_up'] }}

                                </div>

                                <div
                                    class="
                                        text-xs
                                        text-muted
                                    "
                                >

                                    {{ $item['tanggal_rencana'] }}

                                </div>

                            </div>

                            <div
                                class="
                                    mt-1
                                    text-sm
                                    text-muted
                                "
                            >

                                {{ $item['sales'] }}

                            </div>

                            <div
                                class="
                                    mt-1
                                    text-sm
                                "
                            >

                                {{ $item['instansi'] }}

                            </div>

                            <div
                                class="
                                    mt-2
                                    flex
                                    flex-wrap
                                    gap-2
                                "
                            >

                                <span
                                    class="
                                        rounded-full
                                        bg-slate-100
                                        px-3
                                        py-1
                                        text-xs
                                    "
                                >
                                    {{ $item['approval_status'] }}
                                </span>

                                <span
                                    class="
                                        rounded-full
                                        bg-slate-100
                                        px-3
                                        py-1
                                        text-xs
                                    "
                                >
                                    {{ $item['status_proses'] }}
                                </span>

                                @if($item['has_lkh'])

                                    <span
                                        class="
                                            rounded-full
                                            bg-green-100
                                            px-3
                                            py-1
                                            text-xs
                                            text-green-700
                                        "
                                    >
                                        LKH Submitted
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div
                class="
                    py-10
                    text-center
                    text-sm
                    text-muted
                "
            >
                Belum ada timeline follow up.
            </div>

        @endif

    </div>

</div>
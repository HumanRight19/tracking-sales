@props([
    'status' => 'terjadwal',
    'approval' => 'pending approval',
])

<div
    class="
        overflow-hidden rounded-3xl
        border border-slate-200
        bg-white
        shadow-soft
        transition-all duration-300
        dark:border-slate-800
        dark:bg-slate-900
    "

    @class([
        'opacity-70 blur-[1px]' => $approval === 'pending approval'
    ])
>

    {{-- Pending Overlay --}}
    @if($approval === 'pending approval')

        <div
            class="
                flex items-center gap-2
                border-b border-slate-200
                bg-slate-100 px-5 py-3
                dark:border-slate-800
                dark:bg-slate-800
            "
        >

            <x-heroicon-o-clock
                class="h-5 w-5 text-slate-500"
            />

            <p
                class="
                    text-xs font-semibold uppercase tracking-wide
                    text-slate-600 dark:text-slate-300
                "
            >
                Menunggu Persetujuan Supervisor
            </p>

        </div>

    @endif

    <div class="space-y-5 p-5">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-4">

            <div class="min-w-0">

                <h3
                    class="
                        truncate text-base font-bold
                        text-slate-900 dark:text-white
                    "
                >
                    PT Maju Bersama
                </h3>

                <p
                    class="
                        mt-1 text-sm
                        text-slate-500 dark:text-slate-400
                    "
                >
                    Survey Kredit Multiguna
                </p>

            </div>

            <x-badges.status
                :status="$status"
            />

        </div>

        {{-- Metadata --}}
        <div class="grid grid-cols-2 gap-3">

            {{-- Tanggal --}}
            <div
                class="
                    rounded-2xl
                    bg-slate-100 p-4
                    dark:bg-slate-800
                "
            >

                <p
                    class="
                        text-xs
                        text-slate-500 dark:text-slate-400
                    "
                >
                    Tanggal
                </p>

                <h4
                    class="
                        mt-2 text-sm font-semibold
                        text-slate-900 dark:text-white
                    "
                >
                    15 Mei 2026
                </h4>

            </div>

            {{-- Jam --}}
            <div
                class="
                    rounded-2xl
                    bg-slate-100 p-4
                    dark:bg-slate-800
                "
            >

                <p
                    class="
                        text-xs
                        text-slate-500 dark:text-slate-400
                    "
                >
                    Jam
                </p>

                <h4
                    class="
                        mt-2 text-sm font-semibold
                        text-slate-900 dark:text-white
                    "
                >
                    10:30 WIB
                </h4>

            </div>

        </div>

        {{-- Target --}}
        <div
            class="
                rounded-2xl
                border border-dashed border-slate-200
                p-4
                dark:border-slate-700
            "
        >

            <p
                class="
                    text-xs
                    text-slate-500 dark:text-slate-400
                "
            >
                Target Output
            </p>

            <p
                class="
                    mt-2 text-sm font-medium
                    text-slate-800 dark:text-slate-200
                "
            >
                Follow up calon nasabah prioritas
            </p>

        </div>

        {{-- Footer --}}
        <div class="flex items-center gap-3">

            {{-- Detail --}}
            <button

                x-on:click="
                    $dispatch(
                        'open-fullscreen',
                        'rkh-detail'
                    )
                "

                class="
                    flex-1 rounded-2xl
                    border border-slate-200
                    px-4 py-3
                    text-sm font-semibold
                    transition hover:bg-slate-100
                    dark:border-slate-700
                    dark:hover:bg-slate-800
                "
            >
                Detail
            </button>

            {{-- CTA --}}
            @if($approval === 'approved')

                <button
                    class="
                        flex-1 rounded-2xl
                        bg-primary
                        px-4 py-3
                        text-sm font-semibold text-white
                    "
                >
                    Isi LKH
                </button>

            @elseif($status === 'expired')

                <button
                    disabled
                    class="
                        flex-1 rounded-2xl
                        bg-red-100
                        px-4 py-3
                        text-sm font-semibold
                        text-red-600
                        dark:bg-red-500/20
                        dark:text-red-300
                    "
                >
                    Expired
                </button>

            @else

                <button
                    disabled
                    class="
                        flex-1 rounded-2xl
                        bg-slate-200
                        px-4 py-3
                        text-sm font-semibold
                        text-slate-500
                        dark:bg-slate-800
                        dark:text-slate-400
                    "
                >
                    Pending
                </button>

            @endif

        </div>

    </div>

</div>
@props([
    'rkh'
])

@php

$statusColor = match ($rkh['approval_status']) {

    'APPROVED' =>
        'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300',

    'REVISION' =>
        'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300',

    'REJECTED' =>
        'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300',

    default =>
        'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300'
};

@endphp

<a
    href="{{ route('supervisor.monitoring.rkh', ['selected' => $rkh['id']]) }}"
    class="
        grid
        grid-cols-12
        gap-4
        px-6
        py-4
        transition
        hover:bg-slate-50
        dark:hover:bg-slate-900/50
    "
>

    {{-- SALES --}}
    <div class="col-span-2">

        <div class="font-medium">
            {{ $rkh['sales']['name'] }}
        </div>

        <div
            class="
                mt-1
                text-xs
                text-muted
            "
        >
            FU {{ $rkh['level_follow_up'] }}
        </div>

    </div>

    {{-- INSTANSI --}}
    <div class="col-span-3">

        <div class="font-medium">

            {{ $rkh['instansi']['nama'] }}

        </div>

        <div
            class="
                mt-1
                text-xs
                text-muted
            "
        >

            {{ $rkh['tanggal_rencana'] }}

        </div>

    </div>

    {{-- APPROVAL --}}
    <div class="col-span-2">

        <span
            class="
                inline-flex
                rounded-full
                px-3
                py-1
                text-xs
                font-medium
                {{ $statusColor }}
            "
        >
            {{ $rkh['approval_status'] }}
        </span>

    </div>

    {{-- EXECUTION --}}
    <div class="col-span-2">

        @if($rkh['has_lkh'])

            <span
                class="
                    inline-flex
                    rounded-full
                    bg-green-100
                    px-3
                    py-1
                    text-xs
                    font-medium
                    text-green-700
                "
            >
                Submitted
            </span>

        @else

            <span
                class="
                    inline-flex
                    rounded-full
                    bg-slate-100
                    px-3
                    py-1
                    text-xs
                    font-medium
                "
            >
                Belum LKH
            </span>

        @endif

    </div>

    {{-- OVERDUE --}}
    <div class="col-span-2">

        @if($rkh['is_overdue'])

            <span
                class="
                    text-sm
                    font-medium
                    text-red-600
                "
            >
                Overdue
            </span>

        @else

            <span
                class="
                    text-sm
                    text-muted
                "
            >
                Normal
            </span>

        @endif

    </div>

    {{-- ACTION --}}
    <div
        class="
            col-span-1
            flex
            justify-end
        "
    >

        <x-heroicon-o-chevron-right
            class="
                h-5
                w-5
                text-muted
            "
        />

    </div>

</a>
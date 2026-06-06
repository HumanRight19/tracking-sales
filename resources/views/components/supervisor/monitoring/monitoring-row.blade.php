@props([
    'row',
])

<tr
    class="
        border-b
        border-default
        hover:bg-slate-50
        dark:hover:bg-slate-900/50
        transition
    "
>

    {{-- SALES --}}
    <td class="px-6 py-4">

        <div>

            <p class="font-medium">
                {{ $row['sales']['name'] ?? '-' }}
            </p>

        </div>

    </td>

    {{-- INSTANSI --}}
    <td class="px-6 py-4">

        <div
            class="
                max-w-xs
                truncate
            "
        >
            {{ $row['instansi']['nama'] ?? '-' }}
        </div>

    </td>

    {{-- TANGGAL --}}
    <td class="px-6 py-4">

        {{ $row['tanggal_rencana'] ?? '-' }}

    </td>

    {{-- APPROVAL --}}
    <td class="px-6 py-4">

        <x-supervisor.monitoring.approval-badge
            :status="$row['approval_status']"
        />

    </td>

    {{-- STATUS --}}
    <td class="px-6 py-4">

        <x-supervisor.monitoring.process-badge
            :status="$row['status_proses']"
        />

    </td>

    {{-- FOLLOW UP --}}
    <td class="px-6 py-4">

        <span
            class="
                rounded-full
                bg-slate-100
                px-3
                py-1
                text-xs
                font-semibold
                dark:bg-slate-800
            "
        >
            Level {{ $row['level_follow_up'] ?? 0 }}
        </span>

    </td>

    {{-- LKH --}}
    <td class="px-6 py-4">

        @if($row['has_lkh'])

            <span
                class="
                    rounded-full
                    bg-green-100
                    px-3
                    py-1
                    text-xs
                    font-semibold
                    text-green-700
                "
            >
                Submitted
            </span>

        @else

            <span
                class="
                    rounded-full
                    bg-red-100
                    px-3
                    py-1
                    text-xs
                    font-semibold
                    text-red-700
                "
            >
                Belum
            </span>

        @endif

    </td>

    {{-- OVERDUE --}}
    <td class="px-6 py-4">

        <x-supervisor.monitoring.overdue-badge
            :overdue="$row['is_overdue']"
        />

    </td>

    {{-- UPDATE --}}
    <td class="px-6 py-4">

        <span
            class="
                text-sm
                text-muted
            "
        >
            {{ $row['updated_at'] ?? '-' }}
        </span>

    </td>

    {{-- ACTION --}}
    <td class="px-6 py-4 text-right">

        <div
            class="
                flex
                justify-end
                gap-2
            "
        >

            <a
                href="{{ route('supervisor.monitoring.rkh.show', $row['id']) }}"
                class="
                    rounded-xl
                    border
                    border-default
                    px-3
                    py-2
                    text-xs
                    font-medium
                "
            >
                Detail
            </a>

            <a
                href="{{ route('supervisor.monitoring.rkh.timeline', $row['id']) }}"
                class="
                    rounded-xl
                    border
                    border-default
                    px-3
                    py-2
                    text-xs
                    font-medium
                "
            >
                Timeline
            </a>

        </div>

    </td>

</tr>
@props([
    'overdue' => false,
])

@if($overdue)

    <span
        class="
            inline-flex
            items-center
            rounded-full
            bg-red-100
            px-3
            py-1
            text-xs
            font-semibold
            text-red-700
            dark:bg-red-900/30
            dark:text-red-400
        "
    >
        Overdue
    </span>

@else

    <span
        class="
            inline-flex
            items-center
            rounded-full
            bg-green-100
            px-3
            py-1
            text-xs
            font-semibold
            text-green-700
            dark:bg-green-900/30
            dark:text-green-400
        "
    >
        Normal
    </span>

@endif
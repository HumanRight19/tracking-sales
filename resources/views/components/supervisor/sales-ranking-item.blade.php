@props([
    'name',
    'branch',
    'closing',
    'visit',
    'rank',
])

<div
    class="
        flex items-center justify-between gap-4
        rounded-2xl border border-default
        bg-surface p-4
    "
>

    <div class="flex items-center gap-4">

        {{-- Rank --}}
        <div
            class="
                flex h-12 w-12 items-center justify-center
                rounded-2xl bg-blue-500
                text-lg font-bold text-white
            "
        >
            #{{ $rank }}
        </div>

        {{-- User --}}
        <div>

            <h3 class="font-semibold">
                {{ $name }}
            </h3>

            <p class="text-sm text-muted">
                {{ $branch }}
            </p>

        </div>

    </div>

    {{-- Stats --}}
    <div class="text-right">

        <p class="text-sm font-semibold">
            {{ $closing }} Closing
        </p>

        <p class="text-xs text-muted">
            {{ $visit }} Kunjungan
        </p>

    </div>

</div>
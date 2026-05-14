@props([
    'title',
    'time',
    'status' => null,
])

<div class="relative flex gap-4">

    {{-- Line --}}
    <div class="flex flex-col items-center">

        <div class="h-4 w-4 rounded-full bg-blue-600"></div>

        <div class="mt-1 h-full w-[2px] bg-slate-200 dark:bg-slate-700"></div>

    </div>

    {{-- Content --}}
    <div class="flex-1 pb-6">

        <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">

            <div class="flex items-start justify-between gap-3">

                <div>

                    <h3 class="font-bold">
                        {{ $title }}
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        {{ $time }}
                    </p>

                </div>

                @if($status)

                    <x-badges.status
                        :status="$status"
                    />

                @endif

            </div>

            @if(trim($slot))

                <div class="mt-3 text-sm text-slate-600 dark:text-slate-300">

                    {{ $slot }}

                </div>

            @endif

        </div>

    </div>

</div>
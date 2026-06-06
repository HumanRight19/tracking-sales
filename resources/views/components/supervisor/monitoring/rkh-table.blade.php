@props([
    'monitorings'
])

<div
    class="
        overflow-hidden
        rounded-3xl
        border
        border-default
        bg-surface
        shadow-soft
    "
>

    <div
        class="
            grid
            grid-cols-12
            gap-4
            border-b
            border-default
            bg-slate-50
            px-6
            py-4
            text-xs
            font-bold
            uppercase
            tracking-wide
            text-muted
            dark:bg-slate-900
        "
    >

        <div class="col-span-2">
            Sales
        </div>

        <div class="col-span-3">
            Instansi
        </div>

        <div class="col-span-2">
            Approval
        </div>

        <div class="col-span-2">
            Eksekusi
        </div>

        <div class="col-span-2">
            Monitoring
        </div>

        <div class="col-span-1"></div>

    </div>

    <div
        class="
            divide-y
            divide-default
        "
    >

        @foreach($monitorings as $rkh)

            <x-supervisor.monitoring.rkh-row
                :rkh="$rkh"
            />

        @endforeach

    </div>

</div>
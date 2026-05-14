@props([
    'label',
    'value',
    'color' => 'blue',
])

<div>

    <div class="mb-2 flex items-center justify-between">

        <p class="text-sm font-medium">
            {{ $label }}
        </p>

        <p class="text-sm font-bold">
            {{ $value }}
        </p>

    </div>

    <div class="h-2 rounded-full bg-slate-200 dark:bg-slate-800">

        <div
            class="
                h-2 rounded-full

                @if($color === 'emerald')
                    bg-emerald-500
                @elseif($color === 'amber')
                    bg-amber-500
                @elseif($color === 'red')
                    bg-red-500
                @else
                    bg-blue-500
                @endif
            "
            style="width: 70%"
        ></div>

    </div>

</div>
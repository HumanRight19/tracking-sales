<div class="flex items-center justify-between gap-2">

    {{-- Step 1 --}}
    <div class="flex flex-1 items-center gap-2">

        <div
            :class="step >= 1
                ? 'bg-blue-600 text-white'
                : 'bg-slate-200 text-slate-500 dark:bg-slate-800'"
            class="flex h-10 w-10 items-center justify-center rounded-2xl text-sm font-bold transition-all"
        >
            1
        </div>

        <div
            :class="step > 1
                ? 'bg-blue-600'
                : 'bg-slate-200 dark:bg-slate-800'"
            class="h-1 flex-1 rounded-full transition-all"
        ></div>

    </div>

    {{-- Step 2 --}}
    <div class="flex flex-1 items-center gap-2">

        <div
            :class="step >= 2
                ? 'bg-blue-600 text-white'
                : 'bg-slate-200 text-slate-500 dark:bg-slate-800'"
            class="flex h-10 w-10 items-center justify-center rounded-2xl text-sm font-bold transition-all"
        >
            2
        </div>

        <div
            :class="step > 2
                ? 'bg-blue-600'
                : 'bg-slate-200 dark:bg-slate-800'"
            class="h-1 flex-1 rounded-full transition-all"
        ></div>

    </div>

    {{-- Step 3 --}}
    <div>

        <div
            :class="step >= 3
                ? 'bg-blue-600 text-white'
                : 'bg-slate-200 text-slate-500 dark:bg-slate-800'"
            class="flex h-10 w-10 items-center justify-center rounded-2xl text-sm font-bold transition-all"
        >
            3
        </div>

    </div>

</div>
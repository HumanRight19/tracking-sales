<div
    class="
        overflow-hidden rounded-3xl
        border border-slate-200
        bg-white
        shadow-soft
        dark:border-slate-800
        dark:bg-slate-900
    "
>

    <div class="space-y-5 p-5">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-4">

            <div>

                <h3 class="text-base font-bold">
                    PT Maju Bersama
                </h3>

                <p
                    class="
                        mt-1 text-sm
                        text-slate-500 dark:text-slate-400
                    "
                >
                    Follow up kredit produktif
                </p>

            </div>

            <x-badges.status
                status="proses"
            />

        </div>

        {{-- Metadata --}}
        <div class="grid grid-cols-2 gap-3">

            <div
                class="
                    rounded-2xl
                    bg-slate-100
                    p-4
                    dark:bg-slate-800
                "
            >

                <p class="text-xs text-slate-500">
                    Jam
                </p>

                <h4 class="mt-2 text-sm font-bold">
                    10:30 WIB
                </h4>

            </div>

            <div
                class="
                    rounded-2xl
                    bg-slate-100
                    p-4
                    dark:bg-slate-800
                "
            >

                <p class="text-xs text-slate-500">
                    Follow Up
                </p>

                <h4 class="mt-2 text-sm font-bold">
                    FU 1
                </h4>

            </div>

        </div>

        {{-- CTA --}}
        <button

            x-on:click="
                $dispatch(
                    'open-fullscreen',
                    'lkh-stepper'
                )
            "

            class="
                flex w-full items-center justify-center gap-2
                rounded-2xl
                bg-primary
                px-4 py-4
                text-sm font-semibold text-white
            "
        >

            <x-heroicon-o-clipboard-document-check
                class="h-5 w-5"
            />

            Isi LKH

        </button>

    </div>

</div>
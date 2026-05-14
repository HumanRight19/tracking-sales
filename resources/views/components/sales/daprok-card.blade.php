<div

    x-data="{
        openAction: false
    }"

    class="
        overflow-hidden
        rounded-3xl
        border border-default
        bg-surface
        shadow-soft
    "
>

    {{-- ===================================================== --}}
    {{-- Top --}}
    {{-- ===================================================== --}}

    <div class="p-5">

        <div class="flex items-start justify-between gap-4">

            {{-- Left --}}
            <div class="min-w-0 flex-1">

                <div class="flex items-center gap-3">

                    <h3 class="truncate text-lg font-semibold">
                        PT Maju Jaya Abadi
                    </h3>

                    <x-badges.status
                        status="proses"
                    />

                </div>

                <p class="mt-2 text-sm text-muted">
                    Terakhir dikunjungi 2 hari lalu
                </p>

            </div>

            {{-- Action --}}
            <button

                x-on:click="openAction = true"

                class="
                    rounded-2xl
                    bg-slate-100
                    p-3
                    dark:bg-slate-800
                "
            >

                <x-heroicon-o-ellipsis-horizontal
                    class="h-5 w-5"
                />

            </button>

        </div>

        {{-- ===================================================== --}}
        {{-- Follow Up --}}
        {{-- ===================================================== --}}

        <div class="mt-5">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium">
                    Progress Follow Up
                </p>

                <p class="text-sm text-muted">
                    FU 1 / 2
                </p>

            </div>

            <div class="mt-3 flex items-center gap-2">

                {{-- Initial --}}
                <div
                    class="
                        flex-1 rounded-full
                        bg-blue-500 py-1
                    "
                ></div>

                {{-- FU 1 --}}
                <div
                    class="
                        flex-1 rounded-full
                        bg-amber-500 py-1
                    "
                ></div>

                {{-- FU 2 --}}
                <div
                    class="
                        flex-1 rounded-full
                        bg-slate-200 py-1
                        dark:bg-slate-700
                    "
                ></div>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- Metadata --}}
        {{-- ===================================================== --}}

        <div class="mt-5 grid grid-cols-2 gap-4">

            <div>

                <p class="text-xs text-muted">
                    Kategori
                </p>

                <p class="mt-1 text-sm font-semibold">
                    Hot
                </p>

            </div>

            <div>

                <p class="text-xs text-muted">
                    Last Visit
                </p>

                <p class="mt-1 text-sm font-semibold">
                    11 Mei 2026
                </p>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- CTA --}}
        {{-- ===================================================== --}}

        <div class="mt-5">

            <button
                class="
                    flex w-full items-center justify-center gap-2
                    rounded-2xl
                    bg-primary
                    px-4 py-4
                    text-sm font-semibold text-white
                    shadow-soft
                "
            >

                <x-heroicon-o-calendar-days
                    class="h-5 w-5"
                />

                Buat RKH

            </button>

        </div>

    </div>

    {{-- ===================================================== --}}
    {{-- Bottom Sheet --}}
    {{-- ===================================================== --}}

    <div
        x-show="openAction"
        x-transition.opacity
        x-cloak
        class="
            fixed inset-0 z-[90]
            bg-black/40
            backdrop-blur-sm
        "
        x-on:click="openAction = false"
    ></div>

    <div

        x-show="openAction"

        x-transition:enter="transition duration-300"
        x-transition:enter-start="translate-y-full"
        x-transition:enter-end="translate-y-0"

        x-transition:leave="transition duration-200"
        x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"

        x-cloak

        class="
            fixed inset-x-0 bottom-0 z-[100]
            rounded-t-[32px]
            bg-white
            p-6
            dark:bg-slate-900
        "
    >

        {{-- Handle --}}
        <div
            class="
                mx-auto mb-6
                h-1.5 w-16
                rounded-full
                bg-slate-300
                dark:bg-slate-700
            "
        ></div>

        <div class="space-y-3">

            {{-- Detail --}}
            <button
                class="
                    flex w-full items-center gap-4
                    rounded-2xl
                    bg-slate-100
                    px-5 py-4
                    text-left
                    dark:bg-slate-800
                "
            >

                <x-heroicon-o-eye class="h-5 w-5" />

                <span class="font-medium">
                    Detail
                </span>

            </button>

            {{-- Edit --}}
            <button
                class="
                    flex w-full items-center gap-4
                    rounded-2xl
                    bg-slate-100
                    px-5 py-4
                    text-left
                    dark:bg-slate-800
                "
            >

                <x-heroicon-o-pencil-square class="h-5 w-5" />

                <span class="font-medium">
                    Edit
                </span>

            </button>

            {{-- Delete --}}
            <button
                class="
                    flex w-full items-center gap-4
                    rounded-2xl
                    bg-red-500
                    px-5 py-4
                    text-left
                    text-white
                "
            >

                <x-heroicon-o-trash class="h-5 w-5" />

                <span class="font-medium">
                    Hapus
                </span>

            </button>

        </div>

    </div>

</div>
<header
    class="
        sticky top-0 z-30
        border-b border-default
        bg-surface/80
        backdrop-blur-xl
    "
>

    <div class="flex h-20 items-center justify-between px-6">

        {{-- Left --}}
        <div>

            <h2 class="text-xl font-bold">
                {{ $title ?? 'Supervisor Dashboard' }}
            </h2>

            <p class="mt-1 text-sm text-muted">
                {{ now()->translatedFormat('l, d F Y') }}
            </p>

        </div>

        {{-- Right --}}
        <div class="flex items-center gap-3">

            {{-- Notification --}}
            <button
                class="
                    relative flex h-12 w-12 items-center justify-center
                    rounded-2xl
                    bg-slate-100
                    transition
                    hover:bg-slate-200
                    dark:bg-slate-800
                    dark:hover:bg-slate-700
                "
            >

                <x-heroicon-o-bell class="h-6 w-6" />

                <span
                    class="
                        absolute right-2 top-2
                        h-2.5 w-2.5 rounded-full
                        bg-red-500
                    "
                ></span>

            </button>

            {{-- Dark Mode --}}
            <button

                x-on:click="toggleDarkMode()"

                class="
                    flex h-12 w-12 items-center justify-center
                    rounded-2xl
                    bg-slate-100
                    transition
                    hover:bg-slate-200
                    dark:bg-slate-800
                    dark:hover:bg-slate-700
                "
            >

                <x-heroicon-o-moon
                    class="h-6 w-6"
                    x-show="!darkMode"
                />

                <x-heroicon-o-sun
                    class="h-6 w-6"
                    x-show="darkMode"
                />

            </button>

            {{-- User --}}
            <div
                class="
                    flex items-center gap-3
                    rounded-2xl
                    bg-surface
                    px-4 py-2
                    shadow-soft
                "
            >

                <div
                    class="
                        flex h-11 w-11 items-center justify-center
                        rounded-2xl
                        bg-blue-100
                        text-blue-700
                        dark:bg-blue-500/20
                        dark:text-blue-300
                    "
                >

                    <x-heroicon-o-user class="h-5 w-5" />

                </div>

                <div>

                    <p class="text-sm font-semibold">
                        {{ auth()->user()->nama_user ?? auth()->user()->name }}
                    </p>

                    <p class="text-xs text-muted">
                        Supervisor
                    </p>

                </div>

            </div>

        </div>

    </div>

</header>
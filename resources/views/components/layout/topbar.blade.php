<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/70 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/70">

    <div class="flex h-20 items-center justify-between px-4 lg:px-8">

        <div class="flex items-center gap-3">

            <button
                class="rounded-xl bg-white p-2 shadow-soft dark:bg-slate-900 lg:hidden"
                @click="sidebarOpen = true"
            >
                <x-heroicon-o-bars-3 class="h-5 w-5" />
            </button>

            <div>
                <h2 class="text-lg font-bold">
                    {{ $title ?? 'Dashboard' }}
                </h2>

                <p class="text-sm text-slate-500 dark:text-slate-400">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3">

            {{-- Dark Mode --}}
            <button
                @click="toggleDarkMode()"
                class="rounded-2xl bg-white p-3 shadow-soft transition hover:scale-105 dark:bg-slate-900"
            >
                <x-heroicon-o-moon class="h-5 w-5" x-show="!darkMode" />
                <x-heroicon-o-sun class="h-5 w-5" x-show="darkMode" />
            </button>

            {{-- User --}}
            <div class="flex items-center gap-3 rounded-2xl bg-white px-4 py-2 shadow-soft dark:bg-slate-900">
                <div>
                    <p class="text-sm font-semibold">{{ auth()->user()->nama_user ?? auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">Sales</p>
                </div>
            </div>

        </div>
    </div>
</header>
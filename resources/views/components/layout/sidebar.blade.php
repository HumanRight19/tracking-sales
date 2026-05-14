<aside
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 w-72
           transform transition-all duration-300
           -translate-x-full lg:translate-x-0
           border-r border-slate-200
           bg-white/90 shadow-soft backdrop-blur-xl
           dark:border-slate-800 dark:bg-slate-900/90"
>

    <div class="flex h-20 items-center justify-between px-6">
        <div>
            <h1 class="text-lg font-bold">Track Kredit</h1>
            <p class="text-xs text-slate-500">Sales Monitoring System</p>
        </div>

        <button
            class="lg:hidden"
            @click="sidebarOpen = false"
        >
            ✕
        </button>
    </div>

    <nav class="space-y-2 px-4 py-4">

        <x-layout.sidebar-link
            route="sales.dashboard"
            icon="home"
            label="Dashboard"
        />

        <x-layout.sidebar-link
            route="sales.daprok.index"
            icon="building-office"
            label="Daprok"
        />

        <x-layout.sidebar-link
            route="sales.rkh.index"
            icon="calendar-days"
            label="RKH"
        />

        <x-layout.sidebar-link
            route="sales.lkh.index"
            icon="clipboard-document-check"
            label="LKH"
        />

    </nav>
</aside>
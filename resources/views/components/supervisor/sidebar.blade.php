<aside

    class="
        fixed inset-y-0 left-0 z-50 hidden
        border-r border-default
        bg-surface/90
        shadow-soft
        backdrop-blur-xl
        transition-all duration-300
        lg:block
    "

    :class="sidebarCollapsed ? 'w-24' : 'w-72'"
>

    {{-- Header --}}
    <div
        class="flex h-20 items-center justify-between border-b border-default px-5"
    >

        <div
            x-show="!sidebarCollapsed"
            x-transition
        >

            <h1 class="text-lg font-bold">
                Track Kredit
            </h1>

            <p class="text-xs text-muted">
                Supervisor Panel
            </p>

        </div>

        {{-- Toggle --}}
        <button

            x-on:click="sidebarCollapsed = !sidebarCollapsed"

            class="
                flex h-11 w-11 items-center justify-center
                rounded-2xl
                bg-slate-100
                transition
                hover:bg-slate-200
                dark:bg-slate-800
                dark:hover:bg-slate-700
            "
        >

            <x-heroicon-o-bars-3 class="h-5 w-5" />

        </button>

    </div>

    {{-- Navigation --}}
    <nav class="space-y-2 p-4">

        <x-supervisor.sidebar-link
            route="supervisor.approval.index"
            icon="home"
            label="Dashboard"
        />

        <x-supervisor.sidebar-link
            route="supervisor.approval.index"
            icon="check-badge"
            label="Approval RKH"
        />

        <x-supervisor.sidebar-link
            route="supervisor.monitoring.rkh"
            icon="calendar-days"
            label="Monitoring RKH"
        />

        <x-supervisor.sidebar-link
            route="supervisor.monitoring.lkh"
            icon="clipboard-document-check"
            label="Heatmap Monitoring"
        />

        <x-supervisor.sidebar-link
            route="supervisor.sales.index"
            icon="users"
            label="Sales Performance"
        />

        <x-supervisor.sidebar-link
            route="supervisor.monitoring.map"
            icon="map"
            label="Live Map"
        />

        <x-supervisor.sidebar-link
            route="supervisor.analytics.index"
            icon="chart-bar"
            label="Analytics"
        />

    </nav>

</aside>
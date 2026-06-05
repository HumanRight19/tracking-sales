<x-supervisor-layout>

    <div
        class="space-y-6 p-4 lg:p-6"
        x-data="dashboardRealtime({
            kpi: @js($kpi),
            pendingApprovals: @js($pendingApprovals),
            salesMonitoring: @js($salesMonitoring),
            activities: @js($activities),
        })"

        x-init="init()"
        x-on:destroy.window="destroy()"
    >

        {{-- Header --}}
        <x-ui.section-header
            title="Supervisor Dashboard"
            description="Monitoring aktivitas sales dan approval RKH"
        />

        {{-- KPI --}}
        @include(
            'supervisor.dashboard.partials.kpi'
        )

        {{-- KPI Progress --}}
        <div
            class="
                grid gap-6
                xl:grid-cols-3
            "
        >

            @include(
                'supervisor.dashboard.partials.conversion-rate'
            )

            @include(
                'supervisor.dashboard.partials.monthly-target'
            )

            @include(
                'supervisor.dashboard.partials.performance-status'
            )

        </div>

        {{-- Main Grid --}}
        <div class="grid gap-6 xl:grid-cols-12">

            {{-- Left --}}
            <div class="space-y-6 xl:col-span-8">

                @include(
                    'supervisor.dashboard.partials.pending-approval'
                )

                @include(
                    'supervisor.dashboard.partials.sales-monitoring'
                )

            </div>

            {{-- Right --}}
            <div class="space-y-6 xl:col-span-4 min-w-0">

                @include(
                    'supervisor.dashboard.partials.performance-statistics'
                )

                @include(
                    'supervisor.dashboard.partials.realtime-activity'
                )

            </div>

        </div>

    </div>

</x-supervisor-layout>

<x-supervisor.approval-detail />

@include(
    'supervisor.dashboard.scripts.polling-manager'
)

@include(
    'supervisor.dashboard.scripts.dashboard-state'
)

@include(
    'supervisor.dashboard.scripts.dashboard-realtime'
)
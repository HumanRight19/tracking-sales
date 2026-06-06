@props([
    'statistics'
])

<div
    class="
        grid
        gap-4
        sm:grid-cols-2
        xl:grid-cols-4
    "
>

    <x-supervisor.monitoring.stat-card
        title="Total RKH"
        :value="$statistics['total'] ?? 0"
        variant="info"
    />

    <x-supervisor.monitoring.stat-card
        title="Hari Ini"
        :value="$statistics['today'] ?? 0"
        variant="success"
    />

    <x-supervisor.monitoring.stat-card
        title="Pending Approval"
        :value="$statistics['pending_approval'] ?? 0"
        variant="warning"
    />

    <x-supervisor.monitoring.stat-card
        title="Overdue"
        :value="$statistics['overdue'] ?? 0"
        variant="danger"
    />

</div>
<script>

    function dashboardRealtime(initialState = {}) {

        return {

            ...dashboardState(initialState),

            hashes: {

                kpi: null,

                approvals: null,

                activities: null,

                monitoring: null,
            },

            requests: {

                kpi: false,

                approvals: false,

                activities: false,

                monitoring: false,
            },

            init() {

                this.startPolling()

                document.addEventListener(

                    'visibilitychange',

                    () => {

                        if (!document.hidden) {

                            this.refreshAll()
                        }
                    }
                )
            },

            destroy() {

                dashboardPollingManager
                    .stopAll()
            },

            /*
            |--------------------------------------------------------------------------
            | POLLING
            |--------------------------------------------------------------------------
            */

            startPolling() {

                dashboardPollingManager.start(

                    'kpi',

                    () => this.refreshKpi(),

                    30000
                )

                dashboardPollingManager.start(

                    'approvals',

                    () => this.refreshApprovals(),

                    30000
                )

                dashboardPollingManager.start(

                    'activities',

                    () => this.refreshActivities(),

                    30000
                )

                dashboardPollingManager.start(

                    'monitoring',

                    () => this.refreshMonitoring(),

                    30000
                )
            },

            refreshAll() {

                this.refreshKpi()

                this.refreshApprovals()

                this.refreshActivities()

                this.refreshMonitoring()
            },

            /*
            |--------------------------------------------------------------------------
            | KPI
            |--------------------------------------------------------------------------
            */

            async refreshKpi() {

                if (this.requests.kpi) {

                    return
                }

                this.requests.kpi = true

                this.loading.kpi = true

                const controller =

                    dashboardPollingManager
                        .createController('kpi')

                try {

                    const response = await fetch(

                        '{{ route('supervisor.dashboard.realtime.kpi') }}',

                        {
                            signal: controller.signal,

                            headers: {

                                Accept:
                                    'application/json',
                            }
                        }
                    )

                    if (!response.ok) {

                        return
                    }

                    const data =
                        await response.json()

                    if (
                        data.hash &&
                        data.hash === this.hashes.kpi
                    ) {

                        return
                    }

                    this.hashes.kpi =
                        data.hash

                    if (data.summary) {

                        this.summary =
                            data.summary
                    }

                    if (data.kpi) {

                        this.kpi = {

                            ...this.kpi,

                            ...data.kpi,

                            performance: {

                                ...(this.kpi.performance ?? {}),

                                ...(data.kpi.performance ?? {}),
                            }
                        }
                    }

                } catch (error) {

                    if (
                        error.name !== 'AbortError'
                    ) {

                        console.error(error)
                    }

                } finally {

                    this.loading.kpi = false

                    this.requests.kpi = false

                    dashboardPollingManager
                        .releaseController('kpi')
                }
            },

            /*
            |--------------------------------------------------------------------------
            | APPROVALS
            |--------------------------------------------------------------------------
            */

            async refreshApprovals() {

                if (this.requests.approvals) {

                    return
                }

                this.requests.approvals = true

                this.loading.approvals = true

                const controller =

                    dashboardPollingManager
                        .createController(
                            'approvals'
                        )

                try {

                    const response = await fetch(

                        '{{ route('supervisor.dashboard.realtime.approvals') }}',

                        {
                            signal: controller.signal,

                            headers: {

                                Accept:
                                    'application/json',
                            }
                        }
                    )

                    if (!response.ok) {

                        return
                    }

                    const data =
                        await response.json()

                    if (
                        data.hash &&
                        data.hash === this.hashes.approvals
                    ) {

                        return
                    }

                    this.hashes.approvals =
                        data.hash

                    this.pendingApprovals =
                        data.pending_approvals ?? []

                } catch (error) {

                    if (
                        error.name !== 'AbortError'
                    ) {

                        console.error(error)
                    }

                } finally {

                    this.loading.approvals = false

                    this.requests.approvals = false

                    dashboardPollingManager
                        .releaseController(
                            'approvals'
                        )
                }
            },

            /*
            |--------------------------------------------------------------------------
            | ACTIVITIES
            |--------------------------------------------------------------------------
            */

            async refreshActivities() {

                if (this.requests.activities) {

                    return
                }

                this.requests.activities = true

                this.loading.activities = true

                const controller =

                    dashboardPollingManager
                        .createController(
                            'activities'
                        )

                try {

                    const response = await fetch(

                        '{{ route('supervisor.dashboard.realtime.activities') }}',

                        {
                            signal: controller.signal,

                            headers: {

                                Accept:
                                    'application/json',
                            }
                        }
                    )

                    if (!response.ok) {

                        return
                    }

                    const data =
                        await response.json()

                    if (
                        data.hash &&
                        data.hash === this.hashes.activities
                    ) {

                        return
                    }

                    this.hashes.activities =
                        data.hash

                    this.activities =
                        data.activities ?? []

                } catch (error) {

                    if (
                        error.name !== 'AbortError'
                    ) {

                        console.error(error)
                    }

                } finally {

                    this.loading.activities = false

                    this.requests.activities = false

                    dashboardPollingManager
                        .releaseController(
                            'activities'
                        )
                }
            },

            /*
            |--------------------------------------------------------------------------
            | MONITORING
            |--------------------------------------------------------------------------
            */

            async refreshMonitoring() {

                if (this.requests.monitoring) {

                    return
                }

                this.requests.monitoring = true

                this.loading.monitoring = true

                const controller =

                    dashboardPollingManager
                        .createController(
                            'monitoring'
                        )

                try {

                    const response = await fetch(

                        '{{ route('supervisor.dashboard.realtime.monitoring') }}',

                        {
                            signal: controller.signal,

                            headers: {

                                Accept:
                                    'application/json',
                            }
                        }
                    )

                    if (!response.ok) {

                        return
                    }

                    const data =
                        await response.json()

                    if (
                        data.hash &&
                        data.hash === this.hashes.monitoring
                    ) {

                        return
                    }

                    this.hashes.monitoring =
                        data.hash

                    this.salesMonitoring =
                        data.sales_monitoring ?? []

                } catch (error) {

                    if (
                        error.name !== 'AbortError'
                    ) {

                        console.error(error)
                    }

                } finally {

                    this.loading.monitoring = false

                    this.requests.monitoring = false

                    dashboardPollingManager
                        .releaseController(
                            'monitoring'
                        )
                }
            }
        }
    }

</script>
<script>

function dashboardState(initialState = {}) {

    return {

        /*
        |--------------------------------------------------------------------------
        | LOADING STATE
        |--------------------------------------------------------------------------
        */

        loading: {

            kpi: false,

            approvals: false,

            monitoring: false,

            activities: false,
        },

        /*
        |--------------------------------------------------------------------------
        | SUMMARY
        |--------------------------------------------------------------------------
        */

        summary: {

            active_sales: 0,

            today_visits: 0,

            pending_approval: 0,

            monthly_closing: 0,

            total_rkh: 0,

            approved_rkh: 0,

            revision_rkh: 0,

            rejected_rkh: 0,

            total_list_merah: 0,

            total_lkh: 0,

            total_booking: 0,

            conversion_rate: 0,

            target_achievement: 0,

            monthly_visits: 0,

            monthly_visit_progress: 0,

            closing_progress: 0,

            ...(initialState.summary ?? {}),
        },

        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */

        kpi: {

            total_rkh: 0,

            total_lkh: 0,

            total_closing: 0,

            total_booking: 0,

            total_pending_approval: 0,

            total_approved: 0,

            total_revised: 0,

            total_reject: 0,

            conversion_rate: 0,

            monthly_target: 0,

            target_total: 0,

            performance: {

                excellent: 0,

                good: 0,

                need_improvement: 0,

                ...(
                    initialState.kpi?.performance
                    ?? {}
                ),
            },

            ...(initialState.kpi ?? {}),
        },

        /*
        |--------------------------------------------------------------------------
        | COLLECTIONS
        |--------------------------------------------------------------------------
        */

        pendingApprovals:
            initialState.pendingApprovals ?? [],

        salesMonitoring:
            initialState.salesMonitoring ?? [],

        activities:
            initialState.activities ?? [],

        /*
        |--------------------------------------------------------------------------
        | HASH CACHE
        |--------------------------------------------------------------------------
        */

        hashes: {

            kpi: null,

            approvals: null,

            monitoring: null,

            activities: null,
        },

        /*
        |--------------------------------------------------------------------------
        | REQUEST LOCK
        |--------------------------------------------------------------------------
        */

        requests: {

            kpi: false,

            approvals: false,

            monitoring: false,

            activities: false,
        }
    }
}

</script>
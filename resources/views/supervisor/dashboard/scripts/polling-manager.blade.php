<script>

    window.dashboardPollingManager = {

        timers: {},

        controllers: {},

        running: {},

        /*
        |--------------------------------------------------------------------------
        | START POLLING
        |--------------------------------------------------------------------------
        */

        start(key, callback, interval = 10000) {

            this.stop(key)

            callback()

            this.timers[key] = setInterval(() => {

                if (document.hidden) {

                    return
                }

                callback()

            }, interval)
        },

        /*
        |--------------------------------------------------------------------------
        | STOP SINGLE POLLING
        |--------------------------------------------------------------------------
        */

        stop(key) {

            if (this.timers[key]) {

                clearInterval(
                    this.timers[key]
                )

                delete this.timers[key]
            }

            if (this.controllers[key]) {

                this.controllers[key]
                    .abort()

                delete this.controllers[key]
            }

            delete this.running[key]
        },

        /*
        |--------------------------------------------------------------------------
        | STOP ALL
        |--------------------------------------------------------------------------
        */

        stopAll() {

            Object.keys(this.timers)

                .forEach((key) => {

                    this.stop(key)
                })
        },

        /*
        |--------------------------------------------------------------------------
        | REQUEST LOCK
        |--------------------------------------------------------------------------
        */

        isPolling(key) {

            return this.running[key] === true
        },

        setPolling(key, value) {

            this.running[key] = value
        },

        /*
        |--------------------------------------------------------------------------
        | CONTROLLER
        |--------------------------------------------------------------------------
        */

        createController(key) {

            if (this.controllers[key]) {

                this.controllers[key]
                    .abort()
            }

            this.controllers[key] =
                new AbortController()

            return this.controllers[key]
        },

        releaseController(key) {

            delete this.controllers[key]
        }
    }

</script>
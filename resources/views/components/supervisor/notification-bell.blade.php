<div
    x-data="notificationCenter()"
    x-init="startPolling()"
    class="relative"
>

    {{-- Bell --}}
    <button
        x-on:click="open = !open"

        class="
            relative flex h-12 w-12
            items-center justify-center
            rounded-2xl border border-default
            bg-surface shadow-soft
            transition hover:scale-105
        "
    >

        <x-heroicon-o-bell class="h-6 w-6" />

        {{-- Badge --}}
        <template x-if="unread > 0">

            <div
                class="
                    absolute -right-1 -top-1
                    flex h-6 min-w-[24px]
                    items-center justify-center
                    rounded-full
                    bg-red-500 px-1
                    text-xs font-bold text-white
                "
                x-text="unread"
            ></div>

        </template>

    </button>

    {{-- Dropdown --}}
    <div
        x-show="open"
        x-transition
        x-on:click.outside="open = false"

        class="
            absolute right-0 top-full z-[90] mt-4
            w-[420px] overflow-hidden
            rounded-3xl border border-default
            bg-white dark:bg-slate-900 shadow-2xl
        "
    >

        {{-- Header --}}
        <div
            class="
                flex items-center justify-between
                border-b border-default
                px-5 py-4
            "
        >

            <div>

                <h3 class="font-bold">
                    Notifications
                </h3>

                <p class="text-sm text-muted">
                    Aktivitas terbaru sistem
                </p>

            </div>

            <button
                class="
                    text-xs font-semibold
                    text-primary
                "
            >

                Mark all read

            </button>

        </div>

        {{-- Notification List --}}
        <div
            id="notification-list"
            class="
                max-h-[500px]
                overflow-y-auto
            "
        >

            @include(
                'supervisor.partials.notifications'
            )

        </div>

    </div>

</div>

<script>

function notificationCenter() {

    return {

        open: false,

        unread: 2,

        startPolling() {

            this.refreshNotifications()

            setInterval(() => {

                this.refreshNotifications()

            }, 15000)
        },

        async refreshNotifications() {

            const response = await fetch(
                '{{ route('supervisor.partials.notifications') }}'
            )

            const html = await response.text()

            document
                .getElementById('notification-list')
                .innerHTML = html
        }
    }
}

</script>
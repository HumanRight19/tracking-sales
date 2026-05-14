<div
    x-data="{
        show: false,
        title: '',
        message: '',
        type: 'success',

        init() {

            @if(session('success'))

                this.openToast({
                    type: 'success',
                    message: '{{ session('success') }}'
                })

            @endif

            @if(session('error'))

                this.openToast({
                    type: 'error',
                    message: '{{ session('error') }}'
                })

            @endif

        },

        openToast(payload) {

            this.title = payload.title ?? ''
            this.message = payload.message
            this.type = payload.type ?? 'success'

            this.show = true

            setTimeout(() => {
                this.show = false
            }, 3000)
        }
    }"

    x-on:toast.window="openToast($event.detail)"

    class="pointer-events-none fixed inset-x-0 top-5 z-[100] flex justify-center px-4"
>

    <div
        x-show="show"
        x-transition:enter="transform transition ease-out duration-300"
        x-transition:enter-start="-translate-y-5 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transform transition ease-in duration-200"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="-translate-y-5 opacity-0"

        :class="{

            'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300':
                type === 'success',

            'border-red-200 bg-red-50 text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300':
                type === 'error',

            'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300':
                type === 'warning',

            'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-300':
                type === 'info',

        }"

        class="
            pointer-events-auto
            flex w-full max-w-md
            items-start gap-3
            rounded-3xl
            border
            px-5 py-4
            shadow-2xl
            backdrop-blur-xl
        "
    >

        {{-- Icon --}}
        <div>

            {{-- Success --}}
            <template x-if="type === 'success'">

                <x-heroicon-o-check-circle class="h-6 w-6" />

            </template>

            {{-- Error --}}
            <template x-if="type === 'error'">

                <x-heroicon-o-x-circle class="h-6 w-6" />

            </template>

            {{-- Warning --}}
            <template x-if="type === 'warning'">

                <x-heroicon-o-exclamation-triangle class="h-6 w-6" />

            </template>

            {{-- Info --}}
            <template x-if="type === 'info'">

                <x-heroicon-o-information-circle class="h-6 w-6" />

            </template>

        </div>

        {{-- Message --}}
        <div class="flex-1">

            <div class="flex-1 min-w-0">

                {{-- TITLE --}}
                <template x-if="title">

                    <h3
                        x-text="title"
                        class="text-sm font-bold"
                    ></h3>

                </template>

                {{-- MESSAGE --}}
                <p

                    x-text="message"

                    class="
                        text-sm leading-relaxed
                        opacity-80
                    "

                    :class="{
                        'mt-1': title
                    }"

                ></p>

            </div>

        </div>

        {{-- Close --}}
        <button
            x-on:click="show = false"
            class="
                rounded-xl p-1
                opacity-80
                transition
                hover:bg-black/5
                hover:opacity-100
                dark:hover:bg-white/5
            "
        >

            <x-heroicon-o-x-mark class="h-5 w-5" />

        </button>

    </div>

</div>
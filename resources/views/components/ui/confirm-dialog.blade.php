<div

    x-data="{

        show: false,

        loading: false,

        title: '',

        message: '',

        confirmText: 'Lanjutkan',

        cancelText: 'Batal',

        danger: false,

        onConfirm: null,

        open(payload) {

            this.show = true

            this.loading = false

            this.title = payload.title ?? 'Konfirmasi'

            this.message = payload.message ?? ''

            this.confirmText = payload.confirmText ?? 'Lanjutkan'

            this.cancelText = payload.cancelText ?? 'Batal'

            this.danger = payload.danger ?? false

            this.onConfirm = payload.onConfirm ?? null
        },

        close() {

            if (this.loading) return

            this.show = false
        },

        async confirm() {

            if (!this.onConfirm) {

                this.close()

                return
            }

            this.loading = true

            await this.onConfirm()

            this.loading = false

            this.close()
        }

    }"

    x-on:confirm-dialog.window="open($event.detail)"
>

    {{-- OVERLAY --}}
    <div

        x-show="show"

        x-transition.opacity

        class="
            fixed inset-0 z-[9998]
            bg-black/50
            backdrop-blur-sm
        "
    ></div>

    {{-- DIALOG --}}
    <div

        x-show="show"

        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-y-6 opacity-0 scale-95"
        x-transition:enter-end="translate-y-0 opacity-100 scale-100"

        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-y-0 opacity-100 scale-100"
        x-transition:leave-end="translate-y-6 opacity-0 scale-95"

        class="
            fixed inset-0 z-[9999]
            flex items-end justify-center
            p-4 lg:items-center
        "
    >

        <div

            @click.outside="close()"

            class="
                w-full max-w-md
                rounded-t-[2rem]
                border border-slate-200
                bg-white p-6 shadow-2xl
                dark:border-slate-800
                dark:bg-slate-900
                lg:rounded-[2rem]
            "
        >

            {{-- ICON --}}
            <div class="flex justify-center">

                <div

                    :class="{

                        'bg-red-100 dark:bg-red-500/20':
                            danger,

                        'bg-blue-100 dark:bg-blue-500/20':
                            !danger,

                    }"

                    class="
                        flex h-20 w-20
                        items-center justify-center
                        rounded-full
                    "
                >

                    {{-- DANGER --}}
                    <x-heroicon-o-exclamation-triangle

                        x-show="danger"

                        class="
                            h-10 w-10
                            text-red-600
                            dark:text-red-300
                        "
                    />

                    {{-- NORMAL --}}
                    <x-heroicon-o-question-mark-circle

                        x-show="!danger"

                        class="
                            h-10 w-10
                            text-blue-600
                            dark:text-blue-300
                        "
                    />

                </div>

            </div>

            {{-- CONTENT --}}
            <div class="mt-6 text-center">

                <h2

                    x-text="title"

                    class="
                        text-2xl font-bold
                    "
                ></h2>

                <p

                    x-text="message"

                    class="
                        mt-3 text-sm
                        leading-relaxed
                        text-slate-500
                        dark:text-slate-400
                    "
                ></p>

            </div>

            {{-- ACTIONS --}}
            <div class="mt-8 flex gap-3">

                {{-- CANCEL --}}
                <button

                    x-on:click="close()"

                    class="
                        flex-1 rounded-2xl
                        border border-slate-200
                        px-5 py-4
                        text-sm font-semibold
                        dark:border-slate-700
                    "
                >

                    <span x-text="cancelText"></span>

                </button>

                {{-- CONFIRM --}}
                <button

                    x-on:click="confirm()"

                    :disabled="loading"

                    :class="{

                        'bg-red-600 hover:bg-red-700':
                            danger,

                        'bg-primary hover:opacity-90':
                            !danger,

                    }"

                    class="
                        flex flex-1 items-center
                        justify-center gap-2
                        rounded-2xl
                        px-5 py-4
                        text-sm font-semibold
                        text-white
                        transition
                    "
                >

                    {{-- LOADING --}}
                    <svg

                        x-show="loading"

                        class="
                            h-5 w-5 animate-spin
                        "

                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                    >

                        <circle
                            class="opacity-25"
                            cx="12"
                            cy="12"
                            r="10"
                            stroke="currentColor"
                            stroke-width="4"
                        ></circle>

                        <path
                            class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8v8H4z"
                        ></path>

                    </svg>

                    <span
                        x-show="!loading"
                        x-text="confirmText"
                    ></span>

                    <span x-show="loading">
                        Memproses...
                    </span>

                </button>

            </div>

        </div>

    </div>

</div>
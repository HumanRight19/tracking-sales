@props([
    'name',
])

<div

    x-data="{

        open: false,

        activeModal: null,

        init() {

            window.addEventListener('open-fullscreen', event => {

                this.activeModal = event.detail

                this.open = true

                document.body.classList.add('overflow-hidden')
            })

            window.addEventListener('close-fullscreen', () => {

                this.close()
            })
        },

        close() {

            this.open = false

            setTimeout(() => {

                this.activeModal = null

            }, 200)

            document.body.classList.remove('overflow-hidden')
        }

    }"

    x-show="
        open &&
        activeModal === '{{ $name }}'
    "

    x-cloak
>

    {{-- Desktop Overlay --}}
    <div

        x-show="open"

        x-transition.opacity

        class="
            hidden lg:block
            fixed inset-0 z-[69]
            bg-black/50
            backdrop-blur-sm
        "
    ></div>

    {{-- Modal --}}
    <div

        x-show="open"

        x-transition:enter="
            transform transition
            ease-out duration-300
        "

        x-transition:enter-start="
            translate-y-full
            opacity-0
        "

        x-transition:enter-end="
            translate-y-0
            opacity-100
        "

        x-transition:leave="
            transform transition
            ease-in duration-200
        "

        x-transition:leave-start="
            translate-y-0
            opacity-100
        "

        x-transition:leave-end="
            translate-y-full
            opacity-0
        "

        class="
            fixed inset-0
            z-[70]

            overflow-hidden

            bg-slate-50
            dark:bg-slate-950

            lg:flex
            lg:items-center
            lg:justify-center
            lg:bg-transparent
            lg:p-6
        "
    >

        <div class="
            flex h-full w-full
            flex-col

            lg:h-[92vh]
            lg:max-w-5xl
            lg:overflow-hidden
            lg:rounded-[2rem]
            lg:border lg:border-slate-200
            lg:bg-white
            lg:shadow-2xl

            dark:lg:border-slate-800
            dark:lg:bg-slate-950
        ">

            {{-- Header --}}
            <div class="
                sticky top-0 z-10

                border-b border-slate-200
                bg-white/90
                backdrop-blur-xl

                dark:border-slate-800
                dark:bg-slate-900/90
            ">

                <div class="
                    flex h-16 items-center
                    justify-between
                    px-4 lg:px-6
                ">

                    <div>

                        <h2 class="
                            text-lg font-bold
                        ">
                            {{ $title ?? 'Detail' }}
                        </h2>

                        @isset($description)

                            <p class="
                                text-sm text-slate-500
                                dark:text-slate-400
                            ">
                                {{ $description }}
                            </p>

                        @endisset

                    </div>

                    {{-- Close --}}
                    <button

                        x-on:click="close()"

                        class="
                            flex h-11 w-11
                            items-center justify-center
                            rounded-2xl
                            bg-slate-100
                            transition

                            hover:scale-105

                            dark:bg-slate-800
                        "
                    >

                        <x-heroicon-o-x-mark class="h-5 w-5" />

                    </button>

                </div>

            </div>

            {{-- Content --}}
            <div class="
                flex-1 overflow-y-auto
                p-4 pb-10
                lg:p-6
            ">

                {{ $slot }}

            </div>

        </div>

    </div>

</div>
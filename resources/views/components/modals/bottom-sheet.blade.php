@props([
    'name',
    'maxWidth' => 'max-w-lg',
])

<div

    x-data="{

        open: false,

        activeSheet: null,

        init() {

            window.addEventListener('open-sheet', event => {

                this.activeSheet = event.detail

                this.open = true

                document.body.classList.add('overflow-hidden')
            })

            window.addEventListener('close-sheet', () => {

                this.close()
            })
        },

        close() {

            this.open = false

            setTimeout(() => {

                this.activeSheet = null

            }, 200)

            document.body.classList.remove('overflow-hidden')
        }

    }"

    x-show="
        open &&
        activeSheet === '{{ $name }}'
    "

    x-cloak
>

    {{-- Overlay --}}
    <div
        x-show="open"

        x-transition.opacity

        class="
            fixed inset-0 z-50
            bg-slate-950/50
            backdrop-blur-sm
        "

        @click="close()"
    ></div>

    {{-- Bottom Sheet --}}
    <div

        x-show="open"

        x-transition:enter="
            transform transition
            ease-out duration-300
        "

        x-transition:enter-start="
            translate-y-full
        "

        x-transition:enter-end="
            translate-y-0
        "

        x-transition:leave="
            transform transition
            ease-in duration-200
        "

        x-transition:leave-start="
            translate-y-0
        "

        x-transition:leave-end="
            translate-y-full
        "

        class="
            fixed inset-x-0 bottom-0
            z-50 mx-auto
            flex justify-center
        "
    >

        <div

            @click.outside="close()"

            class="
                w-full {{ $maxWidth }}

                rounded-t-[2rem]
                border border-slate-200
                bg-white
                shadow-2xl

                dark:border-slate-800
                dark:bg-slate-900
            "
        >

            {{-- Handle --}}
            <div class="flex justify-center pt-3">

                <div class="
                    h-1.5 w-16 rounded-full
                    bg-slate-300
                    dark:bg-slate-700
                "></div>

            </div>

            {{-- Content --}}
            <div class="
                max-h-[85vh]
                overflow-y-auto
                p-6
                pb-[max(2rem,env(safe-area-inset-bottom))]
            ">

                {{ $slot }}

            </div>

        </div>

    </div>

</div>
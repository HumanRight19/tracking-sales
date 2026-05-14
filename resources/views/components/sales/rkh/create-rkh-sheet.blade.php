<x-modals.bottom-sheet
    name="create-rkh-sheet"
>

    <div

        x-data="{

            step: 1,

            selectedDate: '',

            selectedDaprok: '',

            isFriday: false,

            quotaUsed: 8,

            quotaLimit: 10,

            hasActiveChain: false,

            isQuotaFull: false,

            validationMessage: '',

            validateForm() {

                this.validationMessage = ''

                /*
                |--------------------------------------------------------------------------
                | Friday Rule
                |--------------------------------------------------------------------------
                */

                if (this.selectedDate) {

                    const date = new Date(this.selectedDate)

                    const day = date.getDay()

                    this.isFriday = day === 5

                    if (this.isFriday) {

                        this.quotaLimit = 2

                    } else {

                        this.quotaLimit = 10
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Quota Validation
                |--------------------------------------------------------------------------
                */

                this.isQuotaFull = this.quotaUsed >= this.quotaLimit

                if (this.isQuotaFull) {

                    this.validationMessage =
                        'Kuota RKH pada tanggal ini sudah penuh.'

                    return
                }

                /*
                |--------------------------------------------------------------------------
                | Active Chain Validation
                |--------------------------------------------------------------------------
                */

                if (this.hasActiveChain) {

                    this.validationMessage =
                        'Instansi masih memiliki chain aktif.'

                    return
                }
            }
        }"

        class="space-y-6"
    >

        {{-- ===================================================== --}}
        {{-- Header --}}
        {{-- ===================================================== --}}

        <div>

            <h2 class="text-xl font-bold">
                Buat RKH
            </h2>

            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Planning kunjungan baru
            </p>

        </div>

        {{-- ===================================================== --}}
        {{-- Stepper --}}
        {{-- ===================================================== --}}

        <div class="flex items-center gap-2">

            {{-- Step 1 --}}
            <div class="flex flex-1 items-center gap-2">

                <div

                    :class="step >= 1
                        ? 'bg-primary text-white'
                        : 'bg-slate-200 text-slate-500 dark:bg-slate-700'
                    "

                    class="
                        flex h-10 w-10 items-center justify-center
                        rounded-full text-sm font-bold
                    "
                >
                    1
                </div>

                <div
                    :class="step >= 1
                        ? 'bg-primary'
                        : 'bg-slate-200 dark:bg-slate-700'
                    "
                    class="h-1 flex-1 rounded-full"
                ></div>

            </div>

            {{-- Step 2 --}}
            <div class="flex flex-1 items-center gap-2">

                <div

                    :class="step >= 2
                        ? 'bg-primary text-white'
                        : 'bg-slate-200 text-slate-500 dark:bg-slate-700'
                    "

                    class="
                        flex h-10 w-10 items-center justify-center
                        rounded-full text-sm font-bold
                    "
                >
                    2
                </div>

                <div
                    :class="step >= 2
                        ? 'bg-primary'
                        : 'bg-slate-200 dark:bg-slate-700'
                    "
                    class="h-1 flex-1 rounded-full"
                ></div>

            </div>

            {{-- Step 3 --}}
            <div class="flex items-center gap-2">

                <div

                    :class="step >= 3
                        ? 'bg-primary text-white'
                        : 'bg-slate-200 text-slate-500 dark:bg-slate-700'
                    "

                    class="
                        flex h-10 w-10 items-center justify-center
                        rounded-full text-sm font-bold
                    "
                >
                    3
                </div>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- STEP 1 --}}
        {{-- ===================================================== --}}

        <div
            x-show="step === 1"
            x-transition
            class="space-y-5"
        >

            {{-- Daprok --}}
            <div>

                <label class="text-sm font-semibold">
                    Pilih Daprok
                </label>

                <select

                    x-model="selectedDaprok"

                    x-on:change="

                        /*
                        |--------------------------------------------------------------------------
                        | Simulasi Active Chain
                        |--------------------------------------------------------------------------
                        */

                        hasActiveChain =
                            selectedDaprok === 'PT Maju Bersama'

                        validateForm()
                    "

                    class="
                        mt-2 w-full rounded-2xl
                        border border-slate-200
                        bg-white px-4 py-4
                        text-sm
                        dark:border-slate-700
                        dark:bg-slate-900
                    "
                >
                    <option>
                        PT Maju Jaya
                    </option>

                    <option>
                        PT Sejahtera Bersama
                    </option>

                </select>

            </div>

            {{-- Tanggal --}}
            <div>

                <label class="text-sm font-semibold">
                    Tanggal Kunjungan
                </label>

                <input
                    type="date"

                    x-model="selectedDate"

                    x-on:change="validateForm()"

                    class="
                        mt-2 w-full rounded-2xl
                        border border-slate-200
                        bg-white px-4 py-4
                        text-sm
                        dark:border-slate-700
                        dark:bg-slate-900
                    "
                />

            </div>

            <div
                x-show="isFriday"
                x-transition
                class="
                    rounded-2xl
                    border border-blue-200
                    bg-blue-50
                    p-4
                    dark:border-blue-500/20
                    dark:bg-blue-500/10
                "
            >

                <div class="flex gap-3">

                    <x-heroicon-o-information-circle
                        class="h-5 w-5 text-blue-500"
                    />

                    <div>

                        <p
                            class="
                                text-sm font-semibold
                                text-blue-700
                                dark:text-blue-300
                            "
                        >
                            Aturan Hari Jumat
                        </p>

                        <p
                            class="
                                mt-1 text-sm
                                text-blue-600
                                dark:text-blue-400
                            "
                        >
                            Maksimal hanya 2 RKH.
                            Sistem akan otomatis menambahkan
                            Review Pipeline jam 15:00.
                        </p>

                    </div>

                </div>

            </div>

            {{-- Warning --}}
            <div
                class="
                    rounded-2xl
                    border border-amber-200
                    bg-amber-50
                    p-4
                    dark:border-amber-500/20
                    dark:bg-amber-500/10
                "
            >

                <div class="flex gap-3">

                    <x-heroicon-o-exclamation-triangle
                        class="
                            h-5 w-5
                            text-amber-500
                        "
                    />

                    <div>

                        <p
                            class="
                                text-sm font-semibold
                                text-amber-700
                                dark:text-amber-300
                            "
                        >
                            Kuota Hampir Penuh
                        </p>

                        <p
                            class="
                                mt-1 text-sm
                                text-amber-600
                                dark:text-amber-400
                            "
                        >
                            Tanggal ini sudah memiliki
                            8 dari 10 RKH.
                        </p>

                    </div>

                </div>

            </div>

            <div
                x-show="validationMessage"
                x-transition
                class="
                    rounded-2xl
                    border border-red-200
                    bg-red-50
                    p-4
                    dark:border-red-500/20
                    dark:bg-red-500/10
                "
            >

                <div class="flex gap-3">

                    <x-heroicon-o-x-circle
                        class="
                            h-5 w-5
                            text-red-500
                        "
                    />

                    <div>

                        <p
                            class="
                                text-sm font-semibold
                                text-red-700
                                dark:text-red-300
                            "
                        >
                            Tidak Dapat Membuat RKH
                        </p>

                        <p
                            class="
                                mt-1 text-sm
                                text-red-600
                                dark:text-red-400
                            "
                            x-text="validationMessage"
                        ></p>

                    </div>

                </div>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- STEP 2 --}}
        {{-- ===================================================== --}}

        <div
            x-show="step === 2"
            x-transition
            class="space-y-5"
        >

            {{-- Tujuan --}}
            <div>

                <label class="text-sm font-semibold">
                    Tujuan Visit
                </label>

                <textarea
                    rows="4"
                    class="
                        mt-2 w-full rounded-2xl
                        border border-slate-200
                        bg-white px-4 py-4
                        text-sm
                        dark:border-slate-700
                        dark:bg-slate-900
                    "
                ></textarea>

            </div>

            {{-- Target --}}
            <div>

                <label class="text-sm font-semibold">
                    Target Output
                </label>

                <input
                    type="text"
                    class="
                        mt-2 w-full rounded-2xl
                        border border-slate-200
                        bg-white px-4 py-4
                        text-sm
                        dark:border-slate-700
                        dark:bg-slate-900
                    "
                />

            </div>

            {{-- Estimasi --}}
            <div>

                <label class="text-sm font-semibold">
                    Estimasi Prospek
                </label>

                <input
                    type="number"
                    class="
                        mt-2 w-full rounded-2xl
                        border border-slate-200
                        bg-white px-4 py-4
                        text-sm
                        dark:border-slate-700
                        dark:bg-slate-900
                    "
                />

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- STEP 3 --}}
        {{-- ===================================================== --}}

        <div
            x-show="step === 3"
            x-transition
            class="space-y-5"
        >

            <div
                class="
                    rounded-3xl
                    bg-slate-100
                    p-5
                    dark:bg-slate-800
                "
            >

                <h3 class="font-semibold">
                    Review RKH
                </h3>

                <div class="mt-5 space-y-4">

                    <div class="flex justify-between gap-4">

                        <p class="text-sm text-slate-500">
                            Daprok
                        </p>

                        <p class="text-sm font-semibold">
                            PT Maju Jaya
                        </p>

                    </div>

                    <div class="flex justify-between gap-4">

                        <p class="text-sm text-slate-500">
                            Tanggal
                        </p>

                        <p class="text-sm font-semibold">
                            15 Mei 2026
                        </p>

                    </div>

                    <div class="flex justify-between gap-4">

                        <p class="text-sm text-slate-500">
                            Target
                        </p>

                        <p class="text-sm font-semibold">
                            Closing Kredit
                        </p>

                    </div>

                </div>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- Footer --}}
        {{-- ===================================================== --}}

        <div class="flex gap-3 pt-2">

            {{-- Back --}}
            <button

                x-show="step > 1"

                x-on:click="step--"

                class="
                    flex-1 rounded-2xl
                    border border-slate-200
                    px-4 py-4
                    text-sm font-semibold
                    dark:border-slate-700
                "
            >
                Kembali
            </button>

            {{-- Next --}}
            <button

                x-show="step < 3"

                x-on:click="step++"

                :disabled="validationMessage !== ''"

                :class="validationMessage !== ''
                    ? 'bg-slate-300 text-slate-500 cursor-not-allowed dark:bg-slate-700'
                    : 'bg-primary text-white'
                "

                class="
                    flex-1 rounded-2xl
                    px-4 py-4
                    text-sm font-semibold
                    transition-all
                "
            >
                Lanjut
            </button>

            {{-- Submit --}}
            <button

                x-show="step === 3"

                :disabled="validationMessage !== ''"

                :class="validationMessage !== ''
                    ? 'bg-slate-300 text-slate-500 cursor-not-allowed dark:bg-slate-700'
                    : 'bg-primary text-white'
                "

                class="
                    flex-1 rounded-2xl
                    px-4 py-4
                    text-sm font-semibold
                    transition-all
                "
            >
                Submit RKH
            </button>

        </div>

    </div>

</x-modals.bottom-sheet>
<x-modals.fullscreen
    name="lkh-stepper"
>

    <div

        x-data="{

            step: 1,

            kategori: '',

            tindakLanjut: '',

            followUpDate: '',

            showResult: false,

            resultType: 'follow_up',

            previewImage: null,

            uploadProgress: 0,

            gpsStatus: 'active',

            gpsAccuracy: 8,

            handlePreview(event) {

                const file = event.target.files[0]

                if (!file) return

                this.previewImage = URL.createObjectURL(file)

                this.simulateUpload()
            },

            simulateUpload() {

                this.uploadProgress = 0

                const interval = setInterval(() => {

                    this.uploadProgress += 10

                    if (this.uploadProgress >= 100) {

                        clearInterval(interval)

                    }

                }, 100)

            },

            submitLkh() {

                this.showResult = true

                if (this.tindakLanjut === 'closing') {

                    this.resultType = 'closing'

                }

                else if (this.tindakLanjut === 'reject') {

                    this.resultType = 'list_merah'

                }

                else {

                    this.resultType = 'follow_up'

                }

            },
        
        }"

        class="space-y-6"
    >

        {{-- Header --}}
        <div>

            <h2 class="text-2xl font-bold">
                Isi LKH
            </h2>

            <p
                class="
                    mt-1 text-sm
                    text-slate-500 dark:text-slate-400
                "
            >
                Eksekusi aktivitas lapangan
            </p>

        </div>

        {{-- Step Indicator --}}
        <div class="flex items-center gap-2">

            <template x-for="i in 4">

                <div

                    class="h-2 flex-1 rounded-full transition-all"

                    :class="
                        step >= i
                            ? 'bg-primary'
                            : 'bg-slate-200 dark:bg-slate-700'
                    "
                ></div>

            </template>

        </div>

        {{-- Step 1 --}}
        <div
            x-show="step === 1"
            class="space-y-5"
        >

            {{-- Aktivitas --}}
            <div>

                <label class="text-sm font-semibold">
                    Jenis Aktivitas
                </label>

                <select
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
                        Survey
                    </option>

                    <option>
                        Follow Up
                    </option>

                    <option>
                        Presentasi
                    </option>

                </select>

            </div>

            {{-- Hasil --}}
            <div>

                <label class="text-sm font-semibold">
                    Hasil Kunjungan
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

            {{-- Prospek --}}
            <div>

                <label class="text-sm font-semibold">
                    Jumlah Prospek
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

            {{-- Kategori --}}
            <div>

                <label class="text-sm font-semibold">
                    Kategori
                </label>

                <select

                    x-model="kategori"

                    class="
                        mt-2 w-full rounded-2xl
                        border border-slate-200
                        bg-white px-4 py-4
                        text-sm
                        dark:border-slate-700
                        dark:bg-slate-900
                    "
                >

                    <option value="">
                        Pilih Kategori
                    </option>

                    <option value="hot">
                        Hot
                    </option>

                    <option value="warm">
                        Warm
                    </option>

                    <option value="cold">
                        Cold
                    </option>

                </select>

            </div>

            {{-- Estimasi Booking --}}
            <div>

                <label class="text-sm font-semibold">
                    Estimasi Booking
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


        {{-- STEP 2 --}}
        <div
            x-show="step === 2"
            class="space-y-5"
        >

            {{-- HOT / WARM --}}
            <template
                x-if="
                    kategori === 'hot'
                    || kategori === 'warm'
                "
            >

                <div class="space-y-5">

                    {{-- Output Pipeline --}}
                    <div>

                        <label class="text-sm font-semibold">
                            Output Pipeline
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

                    {{-- Tindak Lanjut --}}
                    <div>

                        <label class="text-sm font-semibold">
                            Tindak Lanjut
                        </label>

                        <select

                            x-model="tindakLanjut"

                            class="
                                mt-2 w-full rounded-2xl
                                border border-slate-200
                                bg-white px-4 py-4
                                text-sm
                                dark:border-slate-700
                                dark:bg-slate-900
                            "
                        >

                            <option value="">
                                Pilih Tindak Lanjut
                            </option>

                            <option value="follow_up">
                                Follow Up
                            </option>

                            <option value="closing">
                                Closing
                            </option>

                            <option value="reject">
                                Reject
                            </option>

                        </select>

                    </div>

                    {{-- Follow Up Date --}}
                    <div
                        x-show="tindakLanjut === 'follow_up'"
                    >

                        <label class="text-sm font-semibold">
                            Tanggal Follow Up
                        </label>

                        <input

                            x-model="followUpDate"

                            type="date"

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

            </template>

            {{-- COLD --}}
            <template
                x-if="kategori === 'cold'"
            >

                <div class="space-y-5">

                    {{-- FU Ulang Reject --}}
                    <div>

                        <label class="text-sm font-semibold">
                            FU Ulang Reject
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

                    {{-- Tindak Lanjut --}}
                    <div>

                        <label class="text-sm font-semibold">
                            Tindak Lanjut
                        </label>

                        <select

                            x-model="tindakLanjut"

                            class="
                                mt-2 w-full rounded-2xl
                                border border-slate-200
                                bg-white px-4 py-4
                                text-sm
                                dark:border-slate-700
                                dark:bg-slate-900
                            "
                        >

                            <option value="">
                                Pilih Tindak Lanjut
                            </option>

                            <option value="follow_up">
                                Follow Up
                            </option>

                            <option value="closing">
                                Closing
                            </option>

                            <option value="reject">
                                Reject
                            </option>

                        </select>

                    </div>

                    {{-- Follow Up Date --}}
                    <div
                        x-show="tindakLanjut === 'follow_up'"
                    >

                        <label class="text-sm font-semibold">
                            Tanggal Follow Up
                        </label>

                        <input
                            type="date"

                            x-model="followUpDate"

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

            </template>

        </div>

        {{-- STEP 3 --}}
        <div
            x-show="step === 3"
            class="space-y-5"
        >

            {{-- Anti Fraud Info --}}
            <div
                class="
                    rounded-3xl
                    border border-blue-200
                    bg-blue-50
                    p-5
                    dark:border-blue-500/20
                    dark:bg-blue-500/10
                "
            >

                <div class="flex gap-4">

                    <div
                        class="
                            flex h-12 w-12 items-center justify-center
                            rounded-2xl
                            bg-blue-500 text-white
                        "
                    >

                        <x-heroicon-o-camera
                            class="h-6 w-6"
                        />

                    </div>

                    <div>

                        <h3
                            class="
                                text-sm font-bold
                                text-blue-700
                                dark:text-blue-300
                            "
                        >
                            Bukti Kunjungan Wajib
                        </h3>

                        <p
                            class="
                                mt-1 text-sm
                                text-blue-600
                                dark:text-blue-400
                            "
                        >
                            Foto hanya bisa diupload
                            setelah aktivitas dilakukan.
                        </p>

                    </div>

                </div>

            </div>

            {{-- Upload Area --}}
            <div class="space-y-4">

                {{-- GPS Status --}}
                <div

                    class="
                        rounded-3xl
                        border p-4

                        "

                    :class="{

                        'border-emerald-200 bg-emerald-50 dark:border-emerald-500/20 dark:bg-emerald-500/10':
                            gpsStatus === 'active',

                        'border-amber-200 bg-amber-50 dark:border-amber-500/20 dark:bg-amber-500/10':
                            gpsStatus === 'low',

                        'border-red-200 bg-red-50 dark:border-red-500/20 dark:bg-red-500/10':
                            gpsStatus === 'denied',

                    }"
                >

                    <div class="flex items-start gap-4">

                        {{-- Icon --}}
                        <div

                            class="
                                flex h-12 w-12
                                items-center justify-center
                                rounded-2xl text-white
                            "

                            :class="{

                                'bg-emerald-500': gpsStatus === 'active',

                                'bg-amber-500': gpsStatus === 'low',

                                'bg-red-500': gpsStatus === 'denied',

                            }"
                        >

                            <x-heroicon-o-map-pin
                                class="h-6 w-6"
                            />

                        </div>

                        {{-- Content --}}
                        <div class="flex-1">

                            <template x-if="gpsStatus === 'active'">

                                <div>

                                    <h3
                                        class="
                                            text-sm font-bold
                                            text-emerald-700 dark:text-emerald-300
                                        "
                                    >
                                        GPS Aktif
                                    </h3>

                                    <p
                                        class="
                                            mt-1 text-sm
                                            text-emerald-600 dark:text-emerald-400
                                        "
                                    >
                                        Akurasi
                                        <span x-text="gpsAccuracy"></span>
                                        meter
                                    </p>

                                </div>

                            </template>

                            <template x-if="gpsStatus === 'low'">

                                <div>

                                    <h3
                                        class="
                                            text-sm font-bold
                                            text-amber-700 dark:text-amber-300
                                        "
                                    >
                                        Akurasi GPS Rendah
                                    </h3>

                                    <p
                                        class="
                                            mt-1 text-sm
                                            text-amber-600 dark:text-amber-400
                                        "
                                    >
                                        Dekatkan lokasi ke target visit
                                    </p>

                                </div>

                            </template>

                            <template x-if="gpsStatus === 'denied'">

                                <div>

                                    <h3
                                        class="
                                            text-sm font-bold
                                            text-red-700 dark:text-red-300
                                        "
                                    >
                                        GPS Tidak Aktif
                                    </h3>

                                    <p
                                        class="
                                            mt-1 text-sm
                                            text-red-600 dark:text-red-400
                                        "
                                    >
                                        Aktifkan GPS untuk lanjut upload
                                    </p>

                                </div>

                            </template>

                        </div>

                    </div>

                </div>

                {{-- Upload --}}
                <template x-if="!previewImage">

                    <label
                        class="
                            flex cursor-pointer flex-col items-center
                            justify-center gap-4 rounded-3xl
                            border-2 border-dashed border-slate-300
                            bg-slate-50 px-6 py-14
                            text-center
                            dark:border-slate-700
                            dark:bg-slate-900
                        "
                    >

                        <x-heroicon-o-camera
                            class="h-12 w-12 text-slate-400"
                        />

                        <div>

                            <h3 class="text-sm font-bold">
                                Ambil Foto Kunjungan
                            </h3>

                            <p
                                class="
                                    mt-1 text-xs
                                    text-slate-500
                                "
                            >
                                Kamera akan terbuka otomatis
                            </p>

                        </div>

                        <input

                            x-on:change="handlePreview($event)"

                            type="file"
                            accept="image/*"
                            capture="environment"
                            class="hidden"
                        />

                    </label>

                </template>

                {{-- Preview --}}
                <template x-if="previewImage">

                    <div class="space-y-4">

                        {{-- Image --}}
                        <div class="relative overflow-hidden rounded-3xl">

                            <img

                                :src="previewImage"

                                class="
                                    h-80 w-full object-cover
                                "
                            >

                            {{-- Watermark --}}
                            <div
                                class="
                                    absolute inset-x-0 bottom-0
                                    bg-black/60 p-4
                                    backdrop-blur-md
                                "
                            >

                                <div
                                    class="
                                        space-y-1 text-xs
                                        text-white
                                    "
                                >

                                    <p>
                                        PT Maju Bersama
                                    </p>

                                    <p>
                                        {{ now()->format('d M Y') }}
                                        •
                                        {{ now()->format('H:i') }}
                                    </p>

                                    <p>
                                        Lokasi tervalidasi
                                    </p>

                                </div>

                            </div>

                        </div>

                        {{-- Upload Progress --}}
                        <div
                            x-show="uploadProgress < 100"
                            class="space-y-2"
                        >

                            <div class="flex justify-between text-xs">

                                <span>
                                    Compressing Image
                                </span>

                                <span
                                    x-text="uploadProgress + '%'"
                                ></span>

                            </div>

                            <div
                                class="
                                    h-2 overflow-hidden
                                    rounded-full bg-slate-200
                                    dark:bg-slate-700
                                "
                            >

                                <div

                                    class="
                                        h-full rounded-full
                                        bg-primary transition-all
                                    "

                                    :style="`width:${uploadProgress}%`"
                                ></div>

                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="grid grid-cols-2 gap-3">

                            {{-- Retake --}}
                            <button

                                x-on:click="
                                    previewImage = null
                                    uploadProgress = 0
                                "

                                class="
                                    rounded-2xl
                                    border border-slate-200
                                    px-4 py-4
                                    text-sm font-semibold
                                    dark:border-slate-700
                                "
                            >
                                Ambil Ulang
                            </button>

                            {{-- Confirm --}}
                            <button

                                class="
                                    rounded-2xl
                                    bg-emerald-600
                                    px-4 py-4
                                    text-sm font-semibold text-white
                                "
                            >
                                Gunakan Foto
                            </button>

                        </div>

                    </div>

                </template>

            </div>

        </div>

        {{-- STEP 4 --}}
        <div
            x-show="step === 4"
            class="space-y-5"
        >

            <div
                class="
                    rounded-3xl
                    border border-slate-200
                    bg-white
                    p-5
                    dark:border-slate-800
                    dark:bg-slate-900
                "
            >

                <h3 class="text-lg font-bold">
                    Review Aktivitas
                </h3>

                <div class="mt-5 space-y-4">

                    <div class="flex items-center justify-between">

                        <span class="text-sm text-slate-500">
                            Kategori
                        </span>

                        <span
                            class="text-sm font-semibold capitalize"
                            x-text="kategori"
                        ></span>

                    </div>

                    <div class="flex items-center justify-between">

                        <span class="text-sm text-slate-500">
                            Tindak Lanjut
                        </span>

                        <span
                            class="text-sm font-semibold"
                            x-text="tindakLanjut"
                        ></span>

                    </div>

                    <div
                        x-show="followUpDate"
                        class="flex items-center justify-between"
                    >

                        <span class="text-sm text-slate-500">
                            Follow Up
                        </span>

                        <span
                            class="text-sm font-semibold"
                            x-text="followUpDate"
                        ></span>

                    </div>

                </div>

            </div>

            {{-- Visualization --}}
            <div
                class="
                    rounded-3xl
                    border border-primary/20
                    bg-primary/5
                    p-5
                "
            >

                <h3 class="text-sm font-bold text-primary">
                    Chain Follow Up
                </h3>

                <div class="mt-4 flex items-center gap-2">

                    <div
                        class="
                            rounded-full
                            bg-primary
                            px-4 py-2
                            text-xs font-bold text-white
                        "
                    >
                        Initial
                    </div>

                    <div class="h-1 w-8 rounded-full bg-primary"></div>

                    <div
                        class="
                            rounded-full
                            bg-amber-500
                            px-4 py-2
                            text-xs font-bold text-white
                        "
                    >
                        FU1
                    </div>

                </div>

            </div>

        </div>

        {{-- Footer --}}
        <div class="flex gap-3 pt-4">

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

                x-show="step < 4"

                x-on:click="step++"

                class="
                    flex-1 rounded-2xl
                    bg-primary
                    px-4 py-4
                    text-sm font-semibold text-white
                "
            >
                Lanjut
            </button>

            {{-- Submit --}}
            <button

                x-show="step === 4"

                x-on:click="submitLkh()"

                class="
                    flex-1 rounded-2xl
                    bg-emerald-600
                    px-4 py-4
                    text-sm font-semibold text-white
                "
            >
                Submit LKH
            </button>

        </div>

    </div>

{{-- RESULT SCREEN --}}
<div
    x-show="showResult"
    x-transition.opacity
    class="
        fixed inset-0 z-[999]
        overflow-y-auto
        bg-white p-6
        dark:bg-slate-950
    "
>

    <div
        class="
            mx-auto flex min-h-full
            max-w-lg flex-col
            justify-center
        "
    >

        {{-- ICON --}}
        <div class="flex justify-center">

            {{-- FOLLOW UP --}}
            <template x-if="resultType === 'follow_up'">

                <div
                    class="
                        flex h-28 w-28 items-center
                        justify-center rounded-full
                        bg-blue-100
                        dark:bg-blue-500/20
                    "
                >

                    <x-heroicon-o-arrow-path
                        class="
                            h-14 w-14
                            text-blue-600
                            dark:text-blue-300
                        "
                    />

                </div>

            </template>

            {{-- CLOSING --}}
            <template x-if="resultType === 'closing'">

                <div
                    class="
                        flex h-28 w-28 items-center
                        justify-center rounded-full
                        bg-emerald-100
                        dark:bg-emerald-500/20
                    "
                >

                    <x-heroicon-o-check-circle
                        class="
                            h-14 w-14
                            text-emerald-600
                            dark:text-emerald-300
                        "
                    />

                </div>

            </template>

            {{-- LIST MERAH --}}
            <template x-if="resultType === 'list_merah'">

                <div
                    class="
                        flex h-28 w-28 items-center
                        justify-center rounded-full
                        bg-red-100
                        dark:bg-red-500/20
                    "
                >

                    <x-heroicon-o-x-circle
                        class="
                            h-14 w-14
                            text-red-600
                            dark:text-red-300
                        "
                    />

                </div>

            </template>

        </div>

        {{-- TITLE --}}
        <div class="mt-8 text-center">

            {{-- FOLLOW UP --}}
            <template x-if="resultType === 'follow_up'">

                <div>

                    <h2 class="text-3xl font-bold">
                        Follow Up Berhasil Dibuat
                    </h2>

                    <p
                        class="
                            mt-3 text-sm leading-relaxed
                            text-slate-500
                            dark:text-slate-400
                        "
                    >
                        Sistem otomatis membuat
                        jadwal follow up baru.
                    </p>

                </div>

            </template>

            {{-- CLOSING --}}
            <template x-if="resultType === 'closing'">

                <div>

                    <h2 class="text-3xl font-bold">
                        Nasabah Berhasil Closing
                    </h2>

                    <p
                        class="
                            mt-3 text-sm leading-relaxed
                            text-slate-500
                            dark:text-slate-400
                        "
                    >
                        Aktivitas berhasil diselesaikan.
                    </p>

                </div>

            </template>

            {{-- LIST MERAH --}}
            <template x-if="resultType === 'list_merah'">

                <div>

                    <h2 class="text-3xl font-bold">
                        Status Menjadi List Merah
                    </h2>

                    <p
                        class="
                            mt-3 text-sm leading-relaxed
                            text-slate-500
                            dark:text-slate-400
                        "
                    >
                        Follow up dihentikan otomatis.
                    </p>

                </div>

            </template>

        </div>

        {{-- CHAIN VISUALIZATION --}}
        <div
            class="
                mt-10 rounded-3xl
                border border-slate-200
                bg-slate-50
                p-6
                dark:border-slate-800
                dark:bg-slate-900
            "
        >

            <h3 class="text-sm font-bold">
                Chain Follow Up
            </h3>

            <div
                class="
                    mt-5 flex items-center
                    gap-2 overflow-x-auto
                "
            >

                <div
                    class="
                        rounded-full
                        bg-blue-600
                        px-4 py-2
                        text-xs font-bold text-white
                    "
                >
                    Initial
                </div>

                <div
                    class="h-1 w-8 rounded-full bg-blue-300"
                ></div>

                <div
                    class="
                        rounded-full
                        bg-amber-500
                        px-4 py-2
                        text-xs font-bold text-white
                    "
                >
                    FU1
                </div>

                {{-- AUTO GENERATED --}}
                <template x-if="resultType === 'follow_up'">

                    <div class="flex items-center gap-2">

                        <div
                            class="
                                h-1 w-8 rounded-full
                                bg-amber-300
                            "
                        ></div>

                        <div
                            class="
                                rounded-full
                                bg-primary
                                px-4 py-2
                                text-xs font-bold text-white
                            "
                        >
                            FU2
                        </div>

                    </div>

                </template>

                {{-- CLOSING --}}
                <template x-if="resultType === 'closing'">

                    <div class="flex items-center gap-2">

                        <div
                            class="
                                h-1 w-8 rounded-full
                                bg-emerald-300
                            "
                        ></div>

                        <div
                            class="
                                rounded-full
                                bg-emerald-600
                                px-4 py-2
                                text-xs font-bold text-white
                            "
                        >
                            Closing
                        </div>

                    </div>

                </template>

                {{-- LIST MERAH --}}
                <template x-if="resultType === 'list_merah'">

                    <div class="flex items-center gap-2">

                        <div
                            class="
                                h-1 w-8 rounded-full
                                bg-red-300
                            "
                        ></div>

                        <div
                            class="
                                rounded-full
                                bg-red-600
                                px-4 py-2
                                text-xs font-bold text-white
                            "
                        >
                            List Merah
                        </div>

                    </div>

                </template>

            </div>

        </div>

        {{-- CTA --}}
        <div class="mt-10 space-y-3">

            {{-- Follow Up --}}
            <template x-if="resultType === 'follow_up'">

                <button
                    class="
                        w-full rounded-2xl
                        bg-primary
                        px-5 py-4
                        text-sm font-semibold text-white
                    "
                >
                    Lihat Jadwal Follow Up
                </button>

            </template>

            {{-- Default --}}
            <button

                x-on:click="
                    showResult = false
                    step = 1
                "

                class="
                    w-full rounded-2xl
                    border border-slate-200
                    px-5 py-4
                    text-sm font-semibold
                    dark:border-slate-700
                "
            >
                Kembali ke LKH
            </button>

        </div>

    </div>

</div>

</x-modals.fullscreen>
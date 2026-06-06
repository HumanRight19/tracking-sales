@props([
    'monitoring' => null
])

@if(!$monitoring)

<div
    class="
        rounded-3xl
        border
        border-default
        bg-surface
        p-8
        shadow-soft
    "
>

    <div class="text-center">

        <x-heroicon-o-eye
            class="
                mx-auto
                h-12
                w-12
                text-muted
            "
        />

        <h3
            class="
                mt-4
                text-lg
                font-semibold
            "
        >
            Pilih Data Monitoring
        </h3>

        <p
            class="
                mt-2
                text-sm
                text-muted
            "
        >
            Klik salah satu RKH pada tabel untuk melihat detail.
        </p>

    </div>

</div>

@else

<div
    class="
        rounded-3xl
        border
        border-default
        bg-surface
        shadow-soft
    "
>

    {{-- HEADER --}}

    <div
        class="
            border-b
            border-default
            p-6
        "
    >

        <h2
            class="
                text-lg
                font-semibold
            "
        >
            Detail Monitoring
        </h2>

        <p
            class="
                mt-1
                text-sm
                text-muted
            "
        >
            Informasi lengkap aktivitas sales
        </p>

    </div>

    {{-- CONTENT --}}

    <div class="space-y-6 p-6">

        {{-- SALES --}}

        <div>

            <h4
                class="
                    mb-2
                    text-xs
                    font-bold
                    uppercase
                    tracking-wide
                    text-muted
                "
            >
                Sales
            </h4>

            <div class="font-medium">

                {{ $monitoring['sales']['name'] }}

            </div>

            <div
                class="
                    text-sm
                    text-muted
                "
            >

                {{ $monitoring['sales']['email'] }}

            </div>

        </div>

        {{-- INSTANSI --}}

        <div>

            <h4
                class="
                    mb-2
                    text-xs
                    font-bold
                    uppercase
                    tracking-wide
                    text-muted
                "
            >
                Instansi
            </h4>

            <div>

                {{ $monitoring['instansi']['nama'] }}

            </div>

        </div>

        {{-- TARGET --}}

        <div>

            <h4
                class="
                    mb-2
                    text-xs
                    font-bold
                    uppercase
                    tracking-wide
                    text-muted
                "
            >
                Target Kunjungan
            </h4>

            <div>

                {{ $monitoring['target_kunjungan'] }}

            </div>

        </div>

        {{-- ESTIMASI --}}

        <div>

            <h4
                class="
                    mb-2
                    text-xs
                    font-bold
                    uppercase
                    tracking-wide
                    text-muted
                "
            >
                Estimasi Prospek
            </h4>

            <div>

                {{ $monitoring['estimasi_prospek'] }}

            </div>

        </div>

        {{-- APPROVAL --}}

        <div>

            <h4
                class="
                    mb-2
                    text-xs
                    font-bold
                    uppercase
                    tracking-wide
                    text-muted
                "
            >
                Approval
            </h4>

            <div>

                {{ $monitoring['approval_label'] }}

            </div>

        </div>

        {{-- PROSES --}}

        <div>

            <h4
                class="
                    mb-2
                    text-xs
                    font-bold
                    uppercase
                    tracking-wide
                    text-muted
                "
            >
                Status Proses
            </h4>

            <div>

                {{ $monitoring['status_proses_label'] }}

            </div>

        </div>

        {{-- LKH --}}

        @if($monitoring['lkh'])

            <div>

                <h4
                    class="
                        mb-2
                        text-xs
                        font-bold
                        uppercase
                        tracking-wide
                        text-muted
                    "
                >
                    Hasil Kunjungan
                </h4>

                <div>

                    {{ $monitoring['lkh']['hasil_kunjungan'] }}

                </div>

            </div>

            <div>

                <h4
                    class="
                        mb-2
                        text-xs
                        font-bold
                        uppercase
                        tracking-wide
                        text-muted
                    "
                >
                    Prospek
                </h4>

                <div>

                    {{ $monitoring['lkh']['jumlah_prospek'] }}

                </div>

            </div>

            <div>

                <h4
                    class="
                        mb-2
                        text-xs
                        font-bold
                        uppercase
                        tracking-wide
                        text-muted
                    "
                >
                    GPS Validation
                </h4>

                <div
                    class="
                        flex
                        flex-wrap
                        gap-2
                    "
                >

                    <span
                        class="
                            rounded-full
                            bg-green-100
                            px-3
                            py-1
                            text-xs
                            font-medium
                            text-green-700
                        "
                    >
                        {{ $monitoring['lkh']['is_validated'] ? 'VALID' : 'NOT VALID' }}
                    </span>

                    @if($monitoring['lkh']['is_mock_location'])

                        <span
                            class="
                                rounded-full
                                bg-red-100
                                px-3
                                py-1
                                text-xs
                                font-medium
                                text-red-700
                            "
                        >
                            MOCK GPS
                        </span>

                    @endif

                </div>

            </div>

        @endif

    </div>

</div>

@endif
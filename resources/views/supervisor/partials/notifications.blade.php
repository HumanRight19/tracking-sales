@php

$notifications = [

    [
        'title' => 'RKH baru menunggu approval',
        'desc' => 'Aldo membuat jadwal kunjungan',
        'time' => '2 menit lalu',
        'unread' => true,
        'icon' => 'clipboard-document-check',
    ],

    [
        'title' => 'Sales upload LKH',
        'desc' => 'Rina menyelesaikan kunjungan',
        'time' => '10 menit lalu',
        'unread' => true,
        'icon' => 'map-pin',
    ],

    [
        'title' => 'Closing baru tercapai',
        'desc' => 'Budi berhasil closing nasabah',
        'time' => '35 menit lalu',
        'unread' => false,
        'icon' => 'trophy',
    ],

];

@endphp

<div class="divide-y divide-default">

    @foreach($notifications as $item)

        <button
            class="
                flex w-full items-start gap-4
                px-5 py-4 text-left
                transition hover:bg-slate-50
                dark:hover:bg-slate-800/50
            "

            @class([
                'bg-primary/5' => $item['unread']
            ])
        >

            {{-- Icon --}}
            <div
                class="
                    flex h-11 w-11
                    items-center justify-center
                    rounded-2xl
                    bg-primary/10 text-primary
                "
            >

                <x-dynamic-component
                    :component="'heroicon-o-' . $item['icon']"
                    class="h-5 w-5"
                />

            </div>

            {{-- Content --}}
            <div class="min-w-0 flex-1">

                <div
                    class="
                        flex items-start justify-between
                        gap-3
                    "
                >

                    <h4
                        class="
                            text-sm font-semibold
                            leading-5
                        "
                    >

                        {{ $item['title'] }}

                    </h4>

                    @if($item['unread'])

                        <div
                            class="
                                mt-1 h-2.5 w-2.5
                                rounded-full
                                bg-primary
                            "
                        ></div>

                    @endif

                </div>

                <p
                    class="
                        mt-1 text-sm
                        text-muted
                    "
                >

                    {{ $item['desc'] }}

                </p>

                <p
                    class="
                        mt-3 text-xs
                        text-muted
                    "
                >

                    {{ $item['time'] }}

                </p>

            </div>

        </button>

    @endforeach

</div>
@props([
    'icon' => 'plus',
    'href' => null,
])

@if($href)

    <a
        href="{{ $href }}"
        {{ $attributes->merge([
            'class' => '
                fixed bottom-24 right-5 z-40
                flex h-16 w-16 items-center justify-center
                rounded-2xl
                bg-blue-600
                text-white
                shadow-2xl
                transition-all
                hover:scale-105
                hover:bg-blue-700
                active:scale-95
                lg:hidden
            '
        ]) }}
    >

        <x-dynamic-component
            :component="'heroicon-o-' . $icon"
            class="h-7 w-7"
        />

    </a>

@else

    <button
        {{ $attributes->merge([
            'type' => 'button',
            'class' => '
                fixed bottom-24 right-5 z-40
                flex h-16 w-16 items-center justify-center
                rounded-2xl
                bg-blue-600
                text-white
                shadow-2xl
                transition-all
                hover:scale-105
                hover:bg-blue-700
                active:scale-95
                lg:hidden
            '
        ]) }}
    >

        <x-dynamic-component
            :component="'heroicon-o-' . $icon"
            class="h-7 w-7"
        />

    </button>

@endif
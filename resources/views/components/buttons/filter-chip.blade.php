@props([
    'active' => false,
])

<button

    {{ $attributes->merge([

        'class' => '

            whitespace-nowrap
            rounded-full
            px-4 py-2
            text-sm font-medium
            transition

            ' .

            ($active

                ? 'bg-primary text-white shadow-soft'

                : 'border border-default bg-surface text-muted'
            )
    ]) }}

>

    {{ $slot }}

</button>
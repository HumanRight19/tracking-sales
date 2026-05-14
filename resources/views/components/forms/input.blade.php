@props([
    'label' => null,
    'name',
    'type' => 'text',
])

<div class="space-y-2">

    @if($label)
        <label
            for="{{ $name }}"
            class="block text-sm font-semibold text-slate-700 dark:text-slate-200"
        >
            {{ $label }}
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"

        {{ $attributes->merge([
            'class' => '
                w-full rounded-2xl border border-slate-200
                bg-white px-4 py-3 text-sm
                shadow-sm
                transition-all duration-200
                placeholder:text-slate-400
                focus:border-blue-500
                focus:outline-none
                focus:ring-4
                focus:ring-blue-500/10
                dark:border-slate-800
                dark:bg-slate-900
                dark:text-slate-100
            '
        ]) }}
    />

    @error($name)

        <p class="text-sm font-medium text-red-500">
            {{ $message }}
        </p>

    @enderror

</div>
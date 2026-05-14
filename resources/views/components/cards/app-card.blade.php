<div
    {{ $attributes->merge([
        'class' => 'rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-300 dark:border-slate-800 dark:bg-slate-900'
    ]) }}
>
    {{ $slot }}
</div>
<div {{ $attributes->merge([
    'class' => 'rounded-card border border-slate-200 bg-white p-5 shadow-soft transition-all duration-300 dark:border-slate-800 dark:bg-slate-900'
]) }}>
    {{ $slot }}
</div>
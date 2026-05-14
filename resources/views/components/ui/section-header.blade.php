@props([
    'title',
    'description' => null,
])

<div class="mb-4 flex items-center justify-between">

    <div>
        <h2 class="text-lg font-bold">
            {{ $title }}
        </h2>

        @if($description)
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                {{ $description }}
            </p>
        @endif
    </div>

    @isset($action)
        <div>
            {{ $action }}
        </div>
    @endisset

</div>
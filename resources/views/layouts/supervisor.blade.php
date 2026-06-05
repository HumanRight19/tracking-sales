<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    x-data="supervisorLayout()"
    x-bind:class="{ 'dark': darkMode }"
>
<head>

    <meta charset="utf-8">

    <link rel="icon" type="image/x-icon" href="{{ asset('logo.png') }}">

        <title>{{ config('app.name', 'Kredit Tracking Bank Jateng Sukoharjo') }}</title>

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >
    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>{{ config('app.name') }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="min-h-screen bg-slate-50 dark:bg-slate-950">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <x-supervisor.sidebar />

    {{-- Main --}}
    <div
        class="flex min-h-screen flex-1 flex-col"
        :class="sidebarCollapsed ? 'lg:pl-24' : 'lg:pl-72'"
    >

        {{-- Topbar --}}
        <x-supervisor.topbar />

        @if(session('success'))

            <div

                x-data="{ show: true }"

                x-init="
                    setTimeout(() => {
                        show = false
                    }, 3000)
                "

                x-show="show"

                x-transition

                class="
                    fixed right-6 top-6 z-[999]
                    rounded-2xl bg-emerald-600
                    px-5 py-4 text-sm font-semibold
                    text-white shadow-2xl
                "
            >
                {{ session('success') }}
            </div>

        @endif

        @if(session('error'))

            <div
                class="
                    fixed right-6 top-6 z-[999]
                    rounded-2xl bg-red-600
                    px-5 py-4 text-sm font-semibold
                    text-white shadow-2xl
                "
            >
                {{ session('error') }}
            </div>

        @endif

        {{-- Content --}}
        <main class="page-container flex-1">

            {{ $slot }}

        </main>

    </div>

</div>

<script>

    function supervisorLayout() {

        return {

            darkMode:
                localStorage.getItem('darkMode') === 'true',

            sidebarCollapsed: false,

            toggleDarkMode() {

                this.darkMode = !this.darkMode;

                localStorage.setItem(
                    'darkMode',
                    this.darkMode
                );
            },
        }
    }

</script>

</body>
</html>
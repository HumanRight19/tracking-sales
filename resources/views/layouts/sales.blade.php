<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    x-data="layoutState()"
    x-bind:class="{ 'dark': darkMode }"
    x-init="$watch('sidebarOpen', value => {
        document.body.classList.toggle('overflow-hidden', value)
    })"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden">

<div class="flex min-h-screen overflow-x-hidden">

    {{-- Sidebar Desktop --}}
    <x-layout.sidebar />

    {{-- Overlay Mobile --}}
    <div
        x-show="sidebarOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-cloak
        class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-sm lg:hidden"
        @click="sidebarOpen = false"
    ></div>

    <div class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-72">

        {{-- Topbar --}}
        <x-layout.topbar />

        {{-- Toast --}}
        <x-ui.toast />  

        {{-- Confirmation Dialog --}}
        <x-ui.confirm-dialog />

        {{-- Main Content --}}
        <main class="flex-1 page-container pb-28 lg:pb-8">
            {{ $slot }}
        </main>

        {{-- Mobile Navigation --}}
        <x-layout.mobile-nav />
    </div>
</div>

<script>
    function layoutState() {
        return {
            toastTimeout: null,
            sidebarOpen: false,
            darkMode: localStorage.getItem('darkMode') === 'true',

            init() {
                if (this.darkMode) {
                    document.documentElement.classList.add('dark');
                }
            },
            
            toggleDarkMode() {
                this.darkMode = !this.darkMode;

                localStorage.setItem('darkMode', this.darkMode);

                if (this.darkMode) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
        }
    }
</script>

</body>
</html>
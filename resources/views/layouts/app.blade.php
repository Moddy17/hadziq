<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title> {{ $title . ' - ' . config('app.name') }} </title>
    <link rel="icon" type="image/png" href="{{ asset('images/logos/favicon.svg') }}" />
    @livewireStyles
    @vite([ 'resources/css/app.css', 'resources/js/app.js' ])
    <script>
        localStorage.getItem("_x_darkMode_on") === "true" &&
            document.documentElement.classList.add("dark");
    </script>
    @isset($head)
        {{ $head }}
    @endisset
</head>
<body x-data x-bind="$store.global.documentBody" class="navigation:sideblock is-sidebar-open has-min-sidebar">

    {{-- Page Wrapper --}}
    <div id="root" class="flex min-h-100vh grow bg-slate-50 dark:bg-navy-900" x-cloak>

        {{-- Sidebar --}}
        <div class="sidebar print:hidden">
            @livewire('components.admin.sidebar', [])
            @livewire('components.admin.sidebar-minimized', [])
        </div>

        {{-- App Header --}}
        @livewire('components.admin.header', [])

        {{-- Main --}}
        <main class="flex flex-col w-full min-h-full main-content">

            {{-- Content --}}
            <div class="px-[var(--margin-x)] pb-[var(--margin-x)] flex-1">

                {{-- Title Page --}}
                @livewire('components.admin.title-page', ['title' => $title])

                {{ $slot }}

            </div>
            {{-- / Content --}}

            {{-- Footer --}}
            @livewire('components.admin.footer', [])

        </main>
        {{-- / Main --}}

    </div>
    {{-- / Page Wrapper --}}

    <div id="x-teleport-target"></div>
    @livewireScriptConfig
    <script>
        window.addEventListener("DOMContentLoaded", () => Livewire.start());
    </script>
    @isset($script)
        {{ $script }}
    @endisset
</body>
</html>

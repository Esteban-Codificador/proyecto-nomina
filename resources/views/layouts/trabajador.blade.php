<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F3F4F6]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/logo-icon.svg') }}" type="image/svg+xml">
    <title>{{ $title ?? 'Portal' }} - Zona del Trabajador</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full text-sm" x-data="{ sidebarOpen: false }">
<div class="min-h-full">
    <div x-show="sidebarOpen" class="relative z-50 lg:hidden" x-cloak>
        <div x-show="sidebarOpen" class="fixed inset-0 bg-gray-900/60" @click="sidebarOpen = false"></div>
        <div class="fixed inset-0 flex">
            <div x-show="sidebarOpen" x-transition class="relative mr-14 flex w-full max-w-[220px] flex-1">
                @include('layouts.partials.sidebar-trabajador')
            </div>
        </div>
    </div>

    <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-[220px] lg:flex-col">
        @include('layouts.partials.sidebar-trabajador')
    </div>

    <div class="lg:pl-[220px]">
        <div class="sticky top-0 z-40 flex h-12 items-center gap-x-3 border-b border-[#E5E7EB] bg-white px-4 lg:px-6">
            <button type="button" class="text-gray-500 lg:hidden" @click="sidebarOpen = true">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
            </button>
            <h1 class="text-[15px] font-semibold text-gray-800">@yield('page-title', 'Portal del Trabajador')</h1>
            <div class="ml-auto">
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="text-[13px] text-gray-500 hover:text-gray-700">Cerrar sesion</button>
                </form>
            </div>
        </div>

        <main class="px-4 py-4 lg:px-6">
            @if (session('success'))<x-alert type="success" :dismissible="true" class="mb-3">{{ session('success') }}</x-alert>@endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>

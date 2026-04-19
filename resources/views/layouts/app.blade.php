<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F3F4F6]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/logo-icon.svg') }}" type="image/svg+xml">
    <title>@yield('page-title', 'Dashboard') - {{ config('app.name', 'Nomina') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full text-sm" x-data="{ sidebarOpen: false }">
    <div class="min-h-full">
        {{-- Sidebar movil --}}
        <div x-show="sidebarOpen" class="relative z-50 lg:hidden" x-cloak>
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/60" @click="sidebarOpen = false"></div>
            <div class="fixed inset-0 flex">
                <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-200 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="relative mr-14 flex w-full max-w-[220px] flex-1">
                    @include('layouts.partials.sidebar-content')
                </div>
            </div>
        </div>

        {{-- Sidebar desktop --}}
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-[220px] lg:flex-col">
            @include('layouts.partials.sidebar-content')
        </div>

        {{-- Contenido --}}
        <div class="lg:pl-[220px]">
            {{-- Topbar compacta --}}
            <div class="sticky top-0 z-40 flex h-12 items-center gap-x-3 border-b border-[#E5E7EB] bg-white px-4 lg:px-6">
                <button type="button" class="text-gray-500 lg:hidden" @click="sidebarOpen = true">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                </button>

                <h1 class="text-[15px] font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>

                <div class="ml-auto flex items-center gap-x-3">
                    <button type="button" class="text-gray-400 hover:text-gray-600">
                        <svg class="size-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
                    </button>

                    <div class="h-5 w-px bg-gray-200"></div>

                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2">
                            <span class="inline-flex size-7 items-center justify-center rounded-full bg-[#0E55B9]">
                                <span class="text-xs font-medium text-white">{{ auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 1)) : 'U' }}</span>
                            </span>
                            <span class="hidden text-[13px] font-medium text-gray-700 lg:block">{{ auth()->check() ? auth()->user()->name : 'Usuario' }}</span>
                            <svg class="hidden size-4 text-gray-400 lg:block" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition x-cloak class="absolute right-0 z-10 mt-1.5 w-44 rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5">
                            <a href="#" class="block px-3 py-1.5 text-[13px] text-gray-700 hover:bg-gray-50">Mi perfil</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button type="submit" class="block w-full px-3 py-1.5 text-left text-[13px] text-gray-700 hover:bg-gray-50">Cerrar sesion</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contenido pagina --}}
            <main class="px-4 py-4 lg:px-6">
                @if (session('success'))
                    <x-alert type="success" :dismissible="true" class="mb-3">{{ session('success') }}</x-alert>
                @endif
                @if (session('error'))
                    <x-alert type="error" :dismissible="true" class="mb-3">{{ session('error') }}</x-alert>
                @endif
                @if (session('warning'))
                    <x-alert type="warning" :dismissible="true" class="mb-3">{{ session('warning') }}</x-alert>
                @endif
                @if ($errors->any())
                    <x-alert type="error" class="mb-3">
                        <ul class="list-disc pl-4 space-y-0.5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </x-alert>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>

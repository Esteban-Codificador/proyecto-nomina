<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F3F4F6]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/logo-icon.svg') }}" type="image/svg+xml">
    <title>Iniciar Sesion - {{ config('app.name', 'Nomina') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full text-sm">
    <div class="flex min-h-full flex-col justify-center py-10 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <div class="flex justify-center">
                <img src="{{ asset('images/logo-nomina.svg') }}" alt="Nomina" class="h-10">
            </div>
            <p class="mt-3 text-center text-[13px] text-gray-500">Inicie sesion para continuar</p>
        </div>
        <div class="mt-6 sm:mx-auto sm:w-full sm:max-w-sm">
            <div class="rounded-lg border border-[#E5E7EB] bg-white px-5 py-6 shadow-sm">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>

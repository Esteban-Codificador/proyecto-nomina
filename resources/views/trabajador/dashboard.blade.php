@extends('layouts.trabajador')

@section('page-title', 'Mi Portal')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Bienvenido, {{ $asociado->nombres }}</h2>
        <p class="text-sm text-gray-500">{{ $asociado->empresaCliente?->nombre }}</p>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('trabajador.desprendibles') }}" class="overflow-hidden rounded-lg bg-white p-6 shadow hover:shadow-md transition-shadow">
            <dt class="truncate text-sm font-medium text-gray-500">Desprendibles de Pago</dt>
            <dd class="mt-2 text-sm text-gray-700">Consulta tus recibos de nómina</dd>
        </a>

        <a href="{{ route('trabajador.certificados') }}" class="overflow-hidden rounded-lg bg-white p-6 shadow hover:shadow-md transition-shadow">
            <dt class="truncate text-sm font-medium text-gray-500">Certificados</dt>
            <dd class="mt-2 text-sm text-gray-700">Solicita certificados laborales y de ingresos</dd>
        </a>

        <a href="{{ route('trabajador.vacaciones') }}" class="overflow-hidden rounded-lg bg-white p-6 shadow hover:shadow-md transition-shadow">
            <dt class="truncate text-sm font-medium text-gray-500">Vacaciones</dt>
            <dd class="mt-2 text-sm text-gray-700">Consulta tus vacaciones y días pendientes</dd>
        </a>

        <a href="{{ route('trabajador.turnos') }}" class="overflow-hidden rounded-lg bg-white p-6 shadow hover:shadow-md transition-shadow">
            <dt class="truncate text-sm font-medium text-gray-500">Turnos</dt>
            <dd class="mt-2 text-sm text-gray-700">Revisa tus turnos asignados</dd>
        </a>

        <a href="{{ route('trabajador.perfil') }}" class="overflow-hidden rounded-lg bg-white p-6 shadow hover:shadow-md transition-shadow">
            <dt class="truncate text-sm font-medium text-gray-500">Mi Perfil</dt>
            <dd class="mt-2 text-sm text-gray-700">Datos personales y de contacto</dd>
        </a>
    </div>

    @if($ultimaSabana)
    <div class="mt-8">
        <h3 class="text-base font-semibold text-gray-900">Último Desprendible</h3>
        <div class="mt-4 overflow-hidden rounded-lg bg-white shadow">
            <div class="px-6 py-4">
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <div>
                        <p class="text-xs text-gray-500">Período</p>
                        <p class="text-sm font-medium">{{ $ultimaSabana->fecha_inicio?->format('d/m/Y') }} - {{ $ultimaSabana->fecha_final?->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Total Ingresos</p>
                        <p class="text-sm font-medium text-green-600">${{ number_format($ultimaSabana->total_ingresos, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Total Deducciones</p>
                        <p class="text-sm font-medium text-red-600">${{ number_format($ultimaSabana->total_deducciones, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Neto a Pagar</p>
                        <p class="text-lg font-bold text-gray-900">${{ number_format($ultimaSabana->total_neto, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection

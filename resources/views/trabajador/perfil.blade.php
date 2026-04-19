@extends('layouts.trabajador')

@section('page-title', 'Mi Perfil')

@section('content')
    <div class="space-y-6">
        {{-- Datos personales --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4">
                <h3 class="text-base font-semibold text-gray-900">Datos Personales</h3>
            </div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div><dt class="text-xs text-gray-500">Nombre Completo</dt><dd class="text-sm font-medium">{{ $asociado->nombre_completo }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Documento</dt><dd class="text-sm font-medium">{{ $asociado->tipoDocumento?->nombre }} {{ $asociado->documento }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Fecha de Nacimiento</dt><dd class="text-sm font-medium">{{ $asociado->fecha_nacimiento?->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Email</dt><dd class="text-sm font-medium">{{ $asociado->email }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Teléfono</dt><dd class="text-sm font-medium">{{ $asociado->telefono_movil ?? $asociado->telefono }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Dirección</dt><dd class="text-sm font-medium">{{ $asociado->direccion }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Ciudad</dt><dd class="text-sm font-medium">{{ $asociado->ciudadDomicilio?->nombre }}, {{ $asociado->ciudadDomicilio?->departamento?->nombre }}</dd></div>
                </dl>
            </div>
        </div>

        {{-- Seguridad social --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4">
                <h3 class="text-base font-semibold text-gray-900">Seguridad Social</h3>
            </div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div><dt class="text-xs text-gray-500">EPS</dt><dd class="text-sm font-medium">{{ $asociado->eps?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">AFP</dt><dd class="text-sm font-medium">{{ $asociado->afp?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">ARL</dt><dd class="text-sm font-medium">{{ $asociado->arl?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Caja de Compensación</dt><dd class="text-sm font-medium">{{ $asociado->cajaCompensacion?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Banco</dt><dd class="text-sm font-medium">{{ $asociado->banco?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Cuenta</dt><dd class="text-sm font-medium">{{ $asociado->tipo_cuenta_bancaria }} {{ $asociado->cuenta_bancaria }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('page-title', 'Detalle Vacaciones')

@section('content')
    <x-page-header :title="'Vacaciones: ' . $item->asociado?->nombre_completo">
        <a href="{{ route('nomina.vacaciones.edit', $item) }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Editar</a>
        <a href="{{ route('nomina.vacaciones.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Volver</a>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Informacion</h3></div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-2 gap-4">
                    <div><dt class="text-xs text-gray-500">Trabajador</dt><dd class="text-sm font-medium">{{ $item->asociado?->nombre_completo }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Periodo Vacaciones</dt><dd class="text-sm">{{ $item->fecha_inicio->format('d/m/Y') }} - {{ $item->fecha_final->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Periodo Causado</dt><dd class="text-sm">{{ $item->fecha_inicio_periodo?->format('d/m/Y') ?? '-' }} - {{ $item->fecha_fin_periodo?->format('d/m/Y') ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Dias Vacaciones</dt><dd class="text-sm font-bold">{{ $item->dias_vacaciones }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Dias Pendientes</dt><dd class="text-sm">{{ $item->dias_vacaciones_pendientes }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Compensacion Promedio</dt><dd class="text-sm">${{ number_format($item->compensacion_promedio, 0, ',', '.') }}</dd></div>
                </dl>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Valores</h3></div>
            <div class="px-6 py-4">
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="py-1.5 text-gray-600">Total Legal</td><td class="py-1.5 text-right">${{ number_format($item->total_legal, 0, ',', '.') }}</td></tr>
                        <tr><td class="py-1.5 text-gray-600">Total Extralegal</td><td class="py-1.5 text-right">${{ number_format($item->total_extralegal, 0, ',', '.') }}</td></tr>
                        <tr><td class="py-1.5 text-gray-600">Total Ingresos</td><td class="py-1.5 text-right text-green-600">${{ number_format($item->total_ingresos, 0, ',', '.') }}</td></tr>
                        <tr><td class="py-1.5 text-gray-600">Salud + Pension</td><td class="py-1.5 text-right text-red-600">${{ number_format($item->salud_empleado + $item->pension_empleado, 0, ',', '.') }}</td></tr>
                        <tr><td class="py-1.5 text-gray-600">Total Deducciones</td><td class="py-1.5 text-right text-red-600">${{ number_format($item->total_deducciones, 0, ',', '.') }}</td></tr>
                    </tbody>
                    <tfoot class="border-t-2 border-gray-300">
                        <tr><td class="py-2 font-bold">NETO</td><td class="py-2 text-right text-xl font-bold">${{ number_format($item->total_neto, 0, ',', '.') }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

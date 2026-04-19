@extends('layouts.trabajador')

@section('page-title', 'Desprendibles de Pago')

@section('content')
    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Período</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Ingresos</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Deducciones</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Neto</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($sabanas as $sabana)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        {{ $sabana->fecha_inicio?->format('d/m/Y') }} - {{ $sabana->fecha_final?->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 text-right text-sm text-green-600">${{ number_format($sabana->total_ingresos, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right text-sm text-red-600">${{ number_format($sabana->total_deducciones, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">${{ number_format($sabana->total_neto, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('trabajador.desprendibles.ver', $sabana) }}" class="text-sm font-medium text-teal-600 hover:text-teal-500">Ver detalle</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">No hay desprendibles disponibles.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $sabanas->links() }}
    </div>
@endsection

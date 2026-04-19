@extends('layouts.trabajador')

@section('page-title', 'Mis Turnos')

@section('content')
    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Fecha Inicio</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Fecha Salida</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Total Horas</th>
                    <th class="px-6 py-3 text-center text-xs font-medium uppercase text-gray-500">Asistió</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($turnos as $turno)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $turno->fecha_inicio?->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $turno->fecha_salida?->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 text-right text-sm">{{ $turno->total_horas }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex rounded-full px-2 py-1 text-xs font-medium {{ $turno->asistio ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $turno->asistio ? 'Sí' : 'No' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500">No hay turnos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $turnos->links() }}</div>
@endsection

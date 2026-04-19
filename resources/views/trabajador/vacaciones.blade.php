@extends('layouts.trabajador')

@section('page-title', 'Vacaciones')

@section('content')
    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Período</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Días</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Valor</th>
                    <th class="px-6 py-3 text-center text-xs font-medium uppercase text-gray-500">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($vacaciones as $vac)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $vac->fecha_inicio?->format('d/m/Y') }} - {{ $vac->fecha_final?->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-right text-sm">{{ $vac->dias_vacaciones }}</td>
                    <td class="px-6 py-4 text-right text-sm font-medium">${{ number_format($vac->total_neto, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex rounded-full px-2 py-1 text-xs font-medium {{ $vac->pagado ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $vac->pagado ? 'Pagado' : 'Pendiente' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500">No hay vacaciones registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $vacaciones->links() }}</div>
@endsection

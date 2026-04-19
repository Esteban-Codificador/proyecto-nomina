@extends('layouts.app')

@section('page-title', 'Sub-periodo')

@section('content')
    <x-page-header :title="$sub_nomina->fecha_inicial->format('d/m/Y') . ' - ' . $sub_nomina->fecha_final->format('d/m/Y')">
        @unless($sub_nomina->verificado)
            <form action="{{ route('nomina.sub-nominas.liquidar', $sub_nomina) }}" method="POST" class="inline" onsubmit="return confirm('Liquidar este sub-periodo?')">
                @csrf
                <button type="submit" class="rounded-[6px] bg-green-600 px-3 py-[7px] text-[13px] font-medium text-white hover:bg-green-500">Liquidar</button>
            </form>
        @endunless
        <form action="{{ route('nomina.sub-nominas.verificar', $sub_nomina) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="rounded-[6px] {{ $sub_nomina->verificado ? 'bg-amber-500 hover:bg-amber-400' : 'bg-[#0E55B9] hover:bg-[#0A3F8A]' }} px-3 py-[7px] text-[13px] font-medium text-white">
                {{ $sub_nomina->verificado ? 'Desverificar' : 'Verificar' }}
            </button>
        </form>
        @if($totales['trabajadores'] > 0)
            <a href="{{ route('nomina.sub-nominas.sabana-completa', $sub_nomina) }}" class="rounded-[6px] border border-green-300 bg-green-50 px-3 py-[7px] text-[13px] font-medium text-green-700 hover:bg-green-100">Sabana Excel</a>
            <a href="{{ route('nomina.sub-nominas.tirillas-pdf', $sub_nomina) }}" class="rounded-[6px] border border-red-300 bg-red-50 px-3 py-[7px] text-[13px] font-medium text-red-700 hover:bg-red-100">Tirillas PDF</a>
        @endif
        @if($sub_nomina->nominaMes)
            <a href="{{ route('nomina.nominas-mes.show', $sub_nomina->nomina_mes_id) }}" class="rounded-[6px] border border-[#E5E7EB] bg-white px-3 py-[7px] text-[13px] font-medium text-gray-700 hover:bg-gray-50">Volver a Nomina</a>
        @endif
    </x-page-header>

    {{-- Info del sub-periodo --}}
    <div class="mb-4 rounded-lg border border-[#E5E7EB] bg-white">
        <div class="px-4 py-3">
            <dl class="grid grid-cols-2 gap-3 sm:grid-cols-6 text-[13px]">
                <div><dt class="text-[11px] text-gray-500">Periodo</dt><dd class="font-medium">{{ $sub_nomina->fecha_inicial->format('d/m/Y') }} - {{ $sub_nomina->fecha_final->format('d/m/Y') }}</dd></div>
                <div><dt class="text-[11px] text-gray-500">Dias</dt><dd class="font-medium">{{ $sub_nomina->dias_nomina }}</dd></div>
                <div><dt class="text-[11px] text-gray-500">Limite HE</dt><dd>{{ $sub_nomina->limite_horas_extra ?? 0 }}</dd></div>
                <div><dt class="text-[11px] text-gray-500">Forma Pago</dt><dd>{{ $sub_nomina->formaPago?->nombre ?? '-' }}</dd></div>
                <div><dt class="text-[11px] text-gray-500">Fecha Pago</dt><dd>{{ $sub_nomina->fecha_pago?->format('d/m/Y') ?? '-' }}</dd></div>
                <div><dt class="text-[11px] text-gray-500">Estado</dt><dd>
                    @if($sub_nomina->verificado) <x-badge color="blue">Verificada</x-badge>
                    @elseif($totales['trabajadores'] > 0) <x-badge color="green">Liquidada</x-badge>
                    @else <x-badge color="gray">Pendiente</x-badge>
                    @endif
                </dd></div>
            </dl>
        </div>
    </div>

    {{-- Totales --}}
    @if($totales['trabajadores'] > 0)
        <div class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <x-stats-card label="Trabajadores" :value="$totales['trabajadores']" color="indigo" icon='<svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>' />
            <x-stats-card label="Total Ingresos" :value="'$' . number_format($totales['ingresos'], 0, ',', '.')" color="green" icon='<svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>' />
            <x-stats-card label="Total Deducciones" :value="'$' . number_format($totales['deducciones'], 0, ',', '.')" color="red" icon='<svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>' />
            <x-stats-card label="Total Neto" :value="'$' . number_format($totales['neto'], 0, ',', '.')" color="indigo" icon='<svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75" /></svg>' />
        </div>
    @endif

    {{-- Tabla de sabanas --}}
    <x-data-table :headers="[
        ['label' => 'Trabajador', 'key' => 'trabajador'],
        ['label' => 'Dias', 'key' => 'dias', 'class' => 'text-right'],
        ['label' => 'Sueldo', 'key' => 'sueldo', 'class' => 'text-right'],
        ['label' => 'Aux. Transp.', 'key' => 'aux', 'class' => 'text-right'],
        ['label' => 'Ingresos', 'key' => 'ingresos', 'class' => 'text-right'],
        ['label' => 'Deducciones', 'key' => 'deducciones', 'class' => 'text-right'],
        ['label' => 'Neto', 'key' => 'neto', 'class' => 'text-right'],
        ['label' => '', 'key' => 'actions'],
    ]">
        @forelse($sabanas as $sabana)
            <tr class="{{ $loop->even ? 'bg-[#F9FAFB]' : '' }}">
                <td class="px-3 py-2">
                    <p class="text-[13px] font-medium text-gray-900">{{ $sabana->contratoAsociado?->asociado?->apellidos }} {{ $sabana->contratoAsociado?->asociado?->nombres }}</p>
                    <p class="text-[11px] text-gray-500">{{ $sabana->contratoAsociado?->asociado?->documento }}</p>
                </td>
                <td class="px-3 py-2 text-right text-[13px]">{{ $sabana->dias_trabajados }}</td>
                <td class="px-3 py-2 text-right text-[13px]">${{ number_format($sabana->sueldo_base, 0, ',', '.') }}</td>
                <td class="px-3 py-2 text-right text-[13px]">${{ number_format($sabana->auxilio_transporte, 0, ',', '.') }}</td>
                <td class="px-3 py-2 text-right text-[13px] text-green-700">${{ number_format($sabana->total_ingresos, 0, ',', '.') }}</td>
                <td class="px-3 py-2 text-right text-[13px] text-red-600">${{ number_format($sabana->total_deducciones, 0, ',', '.') }}</td>
                <td class="px-3 py-2 text-right text-[13px] font-semibold">${{ number_format($sabana->total_neto, 0, ',', '.') }}</td>
                <td class="px-3 py-2">
                    <x-action-button :href="route('nomina.sabanas.show', $sabana)" icon="view" />
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="px-4 py-8 text-center text-[13px] text-gray-500">
                No hay sabanas. Haga click en "Liquidar" para calcular la nomina de todos los trabajadores activos.
            </td></tr>
        @endforelse
    </x-data-table>
@endsection

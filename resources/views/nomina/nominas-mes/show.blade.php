@extends('layouts.app')

@section('page-title', "Nomina {$nomina->anio}-" . str_pad($nomina->mes, 2, '0', STR_PAD_LEFT))

@section('content')
    <x-page-header :title="'Nomina ' . $nomina->anio . '-' . str_pad($nomina->mes, 2, '0', STR_PAD_LEFT)" :description="'Secuencia #' . $nomina->secuencia">
        <a href="{{ route('nomina.sub-nominas.create', ['nomina_mes_id' => $nomina->id]) }}" class="rounded-[6px] bg-[#0E55B9] px-3 py-[7px] text-[13px] font-medium text-white hover:bg-[#0A3F8A]">Crear Sub-periodo</a>
        <a href="{{ route('nomina.nominas-mes.edit', $nomina) }}" class="rounded-[6px] border border-[#E5E7EB] bg-white px-3 py-[7px] text-[13px] font-medium text-gray-700 hover:bg-gray-50">Editar</a>
        <a href="{{ route('nomina.nominas-mes.index') }}" class="rounded-[6px] border border-[#E5E7EB] bg-white px-3 py-[7px] text-[13px] font-medium text-gray-700 hover:bg-gray-50">Volver</a>
    </x-page-header>

    {{-- Info del periodo --}}
    <div class="mb-4 rounded-lg border border-[#E5E7EB] bg-white">
        <div class="px-4 py-3">
            <dl class="grid grid-cols-2 gap-3 sm:grid-cols-5 text-[13px]">
                <div><dt class="text-[11px] text-gray-500">Periodo</dt><dd class="font-semibold text-gray-900">{{ $nomina->anio }}-{{ str_pad($nomina->mes, 2, '0', STR_PAD_LEFT) }}</dd></div>
                <div><dt class="text-[11px] text-gray-500">Fecha Pago</dt><dd>{{ $nomina->fecha_pago?->format('d/m/Y') ?? 'Sin definir' }}</dd></div>
                <div><dt class="text-[11px] text-gray-500">Contrato Empresa</dt><dd>{{ $nomina->contratoEmpresa?->numero ?? '-' }}</dd></div>
                <div><dt class="text-[11px] text-gray-500">PILA</dt><dd><x-badge :color="$nomina->pila_pagada ? 'green' : 'yellow'">{{ $nomina->pila_pagada ? 'Pagada' : 'Pendiente' }}</x-badge></dd></div>
                <div><dt class="text-[11px] text-gray-500">Radicacion</dt><dd>{{ $nomina->numero_radicacion ?? '-' }}</dd></div>
            </dl>
        </div>
    </div>

    {{-- Sub-períodos --}}
    <div class="mb-4">
        <h3 class="mb-2 text-[14px] font-semibold text-gray-900">Sub-periodos</h3>

        @if($subNominas->isNotEmpty())
            <div class="space-y-2">
                @foreach($subNominas as $sub)
                    <div class="rounded-lg border border-[#E5E7EB] bg-white">
                        <div class="flex items-center justify-between px-4 py-3">
                            <div class="flex items-center gap-4">
                                <div>
                                    <p class="text-[13px] font-semibold text-gray-900">
                                        {{ $sub->fecha_inicial->format('d/m/Y') }} - {{ $sub->fecha_final->format('d/m/Y') }}
                                    </p>
                                    <p class="text-[11px] text-gray-500">
                                        {{ $sub->dias_nomina }} dias
                                        @if($sub->adicional) <x-badge color="yellow">Adicional</x-badge> @endif
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if($sub->sabanas_count > 0)
                                        <x-badge color="green">{{ $sub->sabanas_count }} sabanas</x-badge>
                                    @else
                                        <x-badge color="gray">Sin liquidar</x-badge>
                                    @endif
                                    @if($sub->verificado)
                                        <x-badge color="blue">Verificada</x-badge>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                @unless($sub->verificado)
                                    <form action="{{ route('nomina.sub-nominas.liquidar', $sub) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Liquidar este sub-periodo? Se recalcularan todas las sabanas.')">
                                        @csrf
                                        <button type="submit" class="rounded-[6px] bg-green-600 px-2.5 py-[5px] text-[12px] font-medium text-white hover:bg-green-500">
                                            Liquidar
                                        </button>
                                    </form>
                                @endunless
                                <a href="{{ route('nomina.sub-nominas.show', $sub) }}" class="rounded-[6px] border border-[#E5E7EB] bg-white px-2.5 py-[5px] text-[12px] font-medium text-gray-600 hover:bg-gray-50">Ver</a>
                                @unless($sub->verificado)
                                    <a href="{{ route('nomina.sub-nominas.edit', $sub) }}" class="rounded-[6px] border border-[#E5E7EB] bg-white px-2.5 py-[5px] text-[12px] font-medium text-gray-600 hover:bg-gray-50">Editar</a>
                                @endunless
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-lg border border-[#E5E7EB] bg-white px-4 py-6 text-center">
                <p class="text-[13px] text-gray-500">No hay sub-periodos. Cree uno para poder liquidar la nomina.</p>
                <a href="{{ route('nomina.sub-nominas.create', ['nomina_mes_id' => $nomina->id]) }}" class="mt-2 inline-block text-[13px] font-medium text-[#0E55B9] hover:underline">Crear sub-periodo</a>
            </div>
        @endif
    </div>
@endsection

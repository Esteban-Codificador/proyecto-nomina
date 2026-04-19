@extends('layouts.app')

@section('page-title', $asociado->nombre_completo)

@section('content')
    <x-page-header :title="$asociado->nombre_completo" :description="$asociado->tipoDocumento?->nombre . ' ' . $asociado->documento">
        <a href="{{ route('clientes.contratos-asociado.create', ['asociado_id' => $asociado->id]) }}" class="rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">Nuevo Contrato</a>
        <a href="{{ route('clientes.asociados.edit', $asociado) }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Editar</a>
        <a href="{{ route('clientes.asociados.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Volver</a>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Columna izquierda: Info personal --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- Datos personales --}}
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Datos Personales</h3></div>
                <div class="px-6 py-4">
                    <dl class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <div><dt class="text-xs text-gray-500">Nombre</dt><dd class="text-sm font-medium">{{ $asociado->nombre_completo }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Documento</dt><dd class="text-sm">{{ $asociado->tipoDocumento?->nombre }} {{ $asociado->documento }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Fecha Nacimiento</dt><dd class="text-sm">{{ $asociado->fecha_nacimiento?->format('d/m/Y') ?? '-' }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Email</dt><dd class="text-sm">{{ $asociado->email ?? '-' }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Celular</dt><dd class="text-sm">{{ $asociado->telefono_movil ?? '-' }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Direccion</dt><dd class="text-sm">{{ $asociado->direccion ?? '-' }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Ciudad</dt><dd class="text-sm">{{ $asociado->ciudadDomicilio?->nombre ?? '-' }}, {{ $asociado->ciudadDomicilio?->departamento?->nombre ?? '' }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Fecha Ingreso</dt><dd class="text-sm">{{ $asociado->fecha_ingreso?->format('d/m/Y') ?? '-' }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Verificado</dt><dd><x-badge :color="$asociado->verificado ? 'green' : 'yellow'">{{ $asociado->verificado ? 'Si' : 'Pendiente' }}</x-badge></dd></div>
                    </dl>
                </div>
            </div>

            {{-- Contratos --}}
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Contratos</h3></div>
                @if($asociado->contratos->isNotEmpty())
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50"><tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Tipo</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Inicio</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Fin</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Sueldo</th>
                            <th class="px-4 py-3 text-center text-xs font-medium uppercase text-gray-500">Estado</th>
                            <th class="px-4 py-3"></th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($asociado->contratos as $contrato)
                                <tr>
                                    <td class="px-4 py-3 text-sm">{{ $contrato->tipoContratoLaboral?->nombre ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $contrato->fecha_inicio->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $contrato->fecha_final?->format('d/m/Y') ?? 'Indefinido' }}</td>
                                    <td class="px-4 py-3 text-sm text-right">${{ number_format($contrato->sueldo_base, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-center"><x-badge :color="$contrato->estado === 'activo' ? 'green' : 'gray'">{{ ucfirst($contrato->estado) }}</x-badge></td>
                                    <td class="px-4 py-3"><x-action-button :href="route('clientes.contratos-asociado.show', $contrato)" icon="view" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="px-6 py-8 text-center text-sm text-gray-500">Sin contratos registrados.</div>
                @endif
            </div>

            {{-- Novedades recientes --}}
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-900">Novedades Recientes</h3>
                    <a href="{{ route('clientes.novedades.create', ['asociado_id' => $asociado->id]) }}" class="text-sm text-indigo-600 hover:text-indigo-500">+ Nueva</a>
                </div>
                @if($asociado->novedades->isNotEmpty())
                    <ul class="divide-y divide-gray-200">
                        @foreach($asociado->novedades as $nov)
                            <li class="flex items-center justify-between px-6 py-3">
                                <div>
                                    <span class="text-sm font-medium">{{ $nov->tipoNovedad?->nombre ?? 'N/A' }}</span>
                                    <span class="ml-2 text-xs text-gray-500">{{ $nov->fecha_inicio?->format('d/m/Y') }}</span>
                                </div>
                                <x-badge :color="$nov->estado === 'pendiente' ? 'yellow' : ($nov->estado === 'aprobada' ? 'green' : 'red')">{{ ucfirst($nov->estado) }}</x-badge>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="px-6 py-8 text-center text-sm text-gray-500">Sin novedades recientes.</div>
                @endif
            </div>
        </div>

        {{-- Columna derecha: SS y dependientes --}}
        <div class="space-y-6">
            {{-- Seguridad Social --}}
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-sm font-semibold text-gray-900">Seguridad Social</h3></div>
                <div class="px-6 py-4 space-y-3">
                    <div><dt class="text-xs text-gray-500">EPS</dt><dd class="text-sm">{{ $asociado->eps?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">AFP</dt><dd class="text-sm">{{ $asociado->afp?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">ARL</dt><dd class="text-sm">{{ $asociado->arl?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Caja</dt><dd class="text-sm">{{ $asociado->cajaCompensacion?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Banco</dt><dd class="text-sm">{{ $asociado->banco?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Cuenta</dt><dd class="text-sm">{{ $asociado->tipo_cuenta_bancaria }} {{ $asociado->cuenta_bancaria }}</dd></div>
                </div>
            </div>

            {{-- Hijos --}}
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-sm font-semibold text-gray-900">Hijos ({{ $asociado->hijos->count() }})</h3></div>
                @if($asociado->hijos->isNotEmpty())
                    <ul class="divide-y divide-gray-200">
                        @foreach($asociado->hijos as $hijo)
                            <li class="px-6 py-2">
                                <p class="text-sm">{{ $hijo->nombre }}</p>
                                <p class="text-xs text-gray-500">{{ $hijo->fecha_nacimiento?->format('d/m/Y') }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="px-6 py-4 text-center text-xs text-gray-500">Sin hijos registrados.</div>
                @endif
            </div>

            {{-- Estudios --}}
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-sm font-semibold text-gray-900">Estudios ({{ $asociado->estudios->count() }})</h3></div>
                @if($asociado->estudios->isNotEmpty())
                    <ul class="divide-y divide-gray-200">
                        @foreach($asociado->estudios as $est)
                            <li class="px-6 py-2">
                                <p class="text-sm">{{ $est->titulo }}</p>
                                <p class="text-xs text-gray-500">{{ $est->tipo_estudio }} - {{ $est->anio }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="px-6 py-4 text-center text-xs text-gray-500">Sin estudios registrados.</div>
                @endif
            </div>
        </div>
    </div>
@endsection

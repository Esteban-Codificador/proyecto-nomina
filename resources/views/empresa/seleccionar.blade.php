@extends('layouts.app')

@section('page-title', 'Seleccionar Empresa')

@section('content')
    <div class="mx-auto max-w-2xl" x-data="empresaSelector()">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Seleccionar Empresa y Proyecto</h2>
            <p class="mt-2 text-sm text-gray-500">Elija la empresa, el proyecto y opcionalmente el contrato con el que desea trabajar.</p>
        </div>

        @if($empresas->isEmpty())
            <x-alert type="info">No hay empresas configuradas. Vaya a Configuracion > Datos Maestros > Tipos de Empresa para crear una.</x-alert>
        @else
            <form action="{{ route('set-empresa') }}" method="POST">
                @csrf

                <div class="space-y-5">
                    {{-- Paso 1: Empresa --}}
                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="border-b border-gray-200 bg-indigo-50 px-6 py-3">
                            <div class="flex items-center gap-2">
                                <span class="flex size-6 items-center justify-center rounded-full bg-indigo-600 text-xs font-bold text-white">1</span>
                                <h3 class="text-sm font-semibold text-indigo-900">Empresa / Asociacion</h3>
                            </div>
                        </div>
                        <div class="px-6 py-4">
                            <select name="empresa_id" x-model="empresaId" @change="onEmpresaChange()" required
                                    class="block w-full rounded-lg border-0 bg-white px-3 py-3 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Seleccione una empresa --</option>
                                @foreach($empresas as $emp)
                                    <option value="{{ $emp->id }}" {{ $currentEmpresaId == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->sigla ? $emp->sigla . ' - ' : '' }}{{ $emp->nombre }}
                                        {{ $emp->nit ? '(NIT: ' . $emp->nit . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Paso 2: Proyecto --}}
                    <div class="overflow-hidden rounded-lg bg-white shadow transition-opacity duration-300" :class="{ 'opacity-50 pointer-events-none': !empresaId }">
                        <div class="border-b border-gray-200 bg-teal-50 px-6 py-3">
                            <div class="flex items-center gap-2">
                                <span class="flex size-6 items-center justify-center rounded-full text-xs font-bold text-white" :class="empresaId ? 'bg-teal-600' : 'bg-gray-400'">2</span>
                                <h3 class="text-sm font-semibold" :class="empresaId ? 'text-teal-900' : 'text-gray-500'">Proyecto / Centro de Costo</h3>
                            </div>
                        </div>
                        <div class="px-6 py-4">
                            <template x-if="loadingProyectos">
                                <div class="flex items-center gap-2 text-sm text-gray-500">
                                    <svg class="size-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    Cargando proyectos...
                                </div>
                            </template>
                            <template x-if="!loadingProyectos">
                                <div>
                                    <template x-if="proyectos.length === 0 && empresaId">
                                        <p class="text-sm text-gray-500">No hay proyectos para esta empresa. <a href="/clientes/empresas/create" class="text-indigo-600 hover:underline">Crear proyecto</a></p>
                                    </template>
                                    <template x-if="proyectos.length > 0">
                                        <select name="proyecto_id" x-model="proyectoId" @change="onProyectoChange()" required
                                                class="block w-full rounded-lg border-0 bg-white px-3 py-3 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-teal-500">
                                            <option value="">-- Seleccione un proyecto --</option>
                                            <template x-for="p in proyectos" :key="p.id">
                                                <option :value="p.id" :selected="p.id == proyectoId" x-text="p.nombre + (p.nit ? ' (NIT: ' + p.nit + ')' : '')"></option>
                                            </template>
                                        </select>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Paso 3: Contrato (obligatorio) --}}
                    <div class="overflow-hidden rounded-lg bg-white shadow transition-opacity duration-300" :class="{ 'opacity-50 pointer-events-none': !proyectoId }">
                        <div class="border-b border-gray-200 bg-amber-50 px-6 py-3">
                            <div class="flex items-center gap-2">
                                <span class="flex size-6 items-center justify-center rounded-full text-xs font-bold text-white" :class="proyectoId ? 'bg-amber-600' : 'bg-gray-400'">3</span>
                                <h3 class="text-sm font-semibold" :class="proyectoId ? 'text-amber-900' : 'text-gray-500'">Contrato / Licitacion <span class="text-red-400">*</span></h3>
                            </div>
                        </div>
                        <div class="px-6 py-4">
                            <template x-if="loadingContratos">
                                <div class="flex items-center gap-2 text-sm text-gray-500">
                                    <svg class="size-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    Cargando contratos...
                                </div>
                            </template>
                            <template x-if="!loadingContratos">
                                <div>
                                    <template x-if="contratos.length === 0 && proyectoId">
                                        <p class="text-sm text-gray-500">No hay contratos activos. <a href="/clientes/contratos-empresa/create" class="text-[#0E55B9] hover:underline">Crear contrato</a></p>
                                    </template>
                                    <template x-if="contratos.length > 0">
                                        <select name="contrato_id" x-model="contratoId" required
                                                class="block w-full rounded-[6px] border border-[#E5E7EB] bg-white px-2.5 py-[7px] text-[13px] text-gray-900 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none">
                                            <option value="">-- Seleccione contrato --</option>
                                            <template x-for="c in contratos" :key="c.id">
                                                <option :value="c.id" :selected="c.id == contratoId" x-text="(c.numero || 'S/N') + ' (' + c.fecha_inicio + ' - ' + (c.fecha_final || 'Indefinido') + ')'"></option>
                                            </template>
                                        </select>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Boton confirmar --}}
                    <div class="flex justify-end">
                        <button type="submit" :disabled="!contratoId"
                                class="rounded-[6px] bg-[#0E55B9] px-4 py-[8px] text-[13px] font-semibold text-white hover:bg-[#0A3F8A] disabled:cursor-not-allowed disabled:opacity-50 transition-all">
                            Confirmar Seleccion
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </div>
@endsection

@push('scripts')
<script>
function empresaSelector() {
    return {
        empresaId: '{{ $currentEmpresaId ?? '' }}',
        proyectoId: '{{ $currentProyectoId ?? '' }}',
        contratoId: '{{ $currentContratoId ?? '' }}',
        proyectos: [],
        contratos: [],
        loadingProyectos: false,
        loadingContratos: false,

        init() {
            if (this.empresaId) this.fetchProyectos(true);
            if (this.proyectoId) this.fetchContratos(true);
        },

        async onEmpresaChange() {
            this.proyectoId = '';
            this.contratoId = '';
            this.contratos = [];
            await this.fetchProyectos();
        },

        async onProyectoChange() {
            this.contratoId = '';
            await this.fetchContratos();
        },

        async fetchProyectos(keepSelection = false) {
            if (!this.empresaId) { this.proyectos = []; return; }
            this.loadingProyectos = true;
            try {
                const res = await fetch('/api/proyectos?empresa_id=' + this.empresaId);
                this.proyectos = await res.json();
                if (!keepSelection) this.proyectoId = '';
            } catch { this.proyectos = []; }
            finally { this.loadingProyectos = false; }
        },

        async fetchContratos(keepSelection = false) {
            if (!this.proyectoId) { this.contratos = []; return; }
            this.loadingContratos = true;
            try {
                const res = await fetch('/api/contratos-empresa?proyecto_id=' + this.proyectoId);
                this.contratos = await res.json();
                if (!keepSelection) this.contratoId = '';
            } catch { this.contratos = []; }
            finally { this.loadingContratos = false; }
        }
    };
}
</script>
@endpush

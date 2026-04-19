@props([
    'departamentoName' => 'departamento_id',
    'ciudadName' => 'ciudad_id',
    'departamentoLabel' => 'Departamento',
    'ciudadLabel' => 'Ciudad',
    'departamentoValue' => null,
    'ciudadValue' => null,
    'departamentos' => [],
    'required' => false,
    'spanDepartamento' => 'sm:col-span-3',
    'spanCiudad' => 'sm:col-span-3',
])

@php
    $depValue = old($departamentoName, $departamentoValue);
    $ciuValue = old($ciudadName, $ciudadValue);
    $uniqueId = 'loc_' . md5($departamentoName . $ciudadName);
@endphp

<div class="contents" x-data="locationSelect_{{ $uniqueId }}()" x-init="init()">
    <div class="{{ $spanDepartamento }}">
        <label for="{{ $departamentoName }}" class="mb-1 block text-[12px] font-medium text-[#6B7280]">{{ $departamentoLabel }}@if($required) <span class="text-red-400">*</span>@endif</label>
        <select name="{{ $departamentoName }}" id="{{ $departamentoName }}" x-model="departamentoId" @change="fetchCiudades()" {{ $required ? 'required' : '' }}
            class="block w-full rounded-[6px] border border-[#E5E7EB] bg-white px-2.5 py-[7px] text-[13px] text-gray-900 focus:border-[#0E55B9] focus:ring-1 focus:ring-[#0E55B9] focus:outline-none">
            <option value="">-- Seleccione --</option>
            @foreach($departamentos as $dep)
                <option value="{{ $dep->id }}" {{ $depValue == $dep->id ? 'selected' : '' }}>{{ $dep->nombre }}</option>
            @endforeach
        </select>
        @error($departamentoName)<p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>@enderror
    </div>
    <div class="{{ $spanCiudad }}">
        <label for="{{ $ciudadName }}" class="mb-1 block text-[12px] font-medium text-[#6B7280]">{{ $ciudadLabel }}@if($required) <span class="text-red-400">*</span>@endif</label>
        <select name="{{ $ciudadName }}" id="{{ $ciudadName }}" x-model="ciudadId" :disabled="!departamentoId || loading" {{ $required ? 'required' : '' }}
            class="block w-full rounded-[6px] border border-[#E5E7EB] bg-white px-2.5 py-[7px] text-[13px] text-gray-900 focus:border-[#0E55B9] focus:ring-1 focus:ring-[#0E55B9] focus:outline-none disabled:bg-[#F9FAFB] disabled:text-gray-400">
            <option value="" x-text="loading ? 'Cargando...' : (!departamentoId ? 'Seleccione depto.' : '-- Seleccione --')"></option>
            <template x-for="c in ciudades" :key="c.id">
                <option :value="c.id" :selected="c.id == ciudadId" x-text="c.nombre"></option>
            </template>
        </select>
        @error($ciudadName)<p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>@enderror
    </div>
</div>

@once
@push('scripts')
<script>
window._locationSelectFactory = function(apiUrl, initialDep, initialCiu) {
    return {
        apiUrl: apiUrl, departamentoId: initialDep || '', ciudadId: initialCiu || '', ciudades: [], loading: false,
        init() { if (this.departamentoId) this.fetchCiudades(true); },
        async fetchCiudades(keep = false) {
            if (!this.departamentoId) { this.ciudades = []; this.ciudadId = ''; return; }
            this.loading = true; if (!keep) this.ciudadId = '';
            try { const r = await fetch(this.apiUrl + '?departamento_id=' + this.departamentoId); this.ciudades = await r.json(); } catch { this.ciudades = []; }
            finally { this.loading = false; }
        }
    };
};
</script>
@endpush
@endonce
<script>function locationSelect_{{ $uniqueId }}() { return window._locationSelectFactory('{{ route("api.ciudades") }}', '{{ $depValue }}', '{{ $ciuValue }}'); }</script>

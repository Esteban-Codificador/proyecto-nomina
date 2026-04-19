@extends('layouts.app')

@section('page-title', $item ? 'Editar Trabajador' : 'Nuevo Trabajador')

@section('content')
    <x-page-header :title="$item ? 'Editar: ' . $item->nombre_completo : 'Nuevo Trabajador'" />

    <form action="{{ $item ? route('clientes.asociados.update', $item) : route('clientes.asociados.store') }}" method="POST">
        @csrf
        @if($item) @method('PUT') @endif

        <div x-data="{ tab: 'personal' }" class="space-y-6">
            {{-- Tabs --}}
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex gap-x-6 overflow-x-auto" aria-label="Tabs">
                    @foreach([
                        'personal' => 'Datos Personales',
                        'contacto' => 'Contacto',
                        'empleo' => 'Empleo',
                        'seguridad' => 'Seguridad Social',
                        'nomina' => 'Nomina',
                        'bancario' => 'Bancario',
                        'documentos' => 'Documentos',
                    ] as $key => $label)
                        <button type="button" @click="tab = '{{ $key }}'"
                                :class="tab === '{{ $key }}' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                                class="whitespace-nowrap border-b-2 px-1 py-3 text-sm font-medium">
                            {{ $label }}
                        </button>
                    @endforeach
                </nav>
            </div>

            {{-- Tab: Datos Personales --}}
            <div x-show="tab === 'personal'" class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-sm font-semibold text-gray-900">Identificacion y Datos Personales</h3></div>
                <div class="px-6 py-5 grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-6">
                    <x-select label="Tipo Documento" name="tipo_documento_id" :options="$tipos_documento" :value="$item?->tipo_documento_id" required span="sm:col-span-2" />
                    <x-input label="Documento" name="documento" :value="$item?->documento" required span="sm:col-span-2" />
                    <x-input label="Fecha Expedicion" name="fecha_expedicion" type="date" :value="$item?->fecha_expedicion?->format('Y-m-d')" span="sm:col-span-2" />
                    <x-input label="Nombres" name="nombres" :value="$item?->nombres" required span="sm:col-span-3" />
                    <x-input label="Apellidos" name="apellidos" :value="$item?->apellidos" required span="sm:col-span-3" />
                    <x-input label="Fecha Nacimiento" name="fecha_nacimiento" type="date" :value="$item?->fecha_nacimiento?->format('Y-m-d')" span="sm:col-span-2" />
                    <x-select label="Genero" name="genero" :value="$item?->genero" :options="['Masculino','Femenino','Otro']" span="sm:col-span-2" />
                    <x-select label="Estado Civil" name="estado_civil" :value="$item?->estado_civil" :options="['Soltero/a','Casado/a','Union Libre','Divorciado/a','Viudo/a']" span="sm:col-span-2" />
                    <x-select label="Nivel Escolar" name="nivel_escolar" :value="$item?->nivel_escolar" :options="['Primaria','Bachiller','Tecnico','Tecnologo','Profesional','Especializacion','Maestria','Doctorado']" span="sm:col-span-2" />
                    <x-select label="Tipo Sangre" name="tipo_sangre" :value="$item?->tipo_sangre" :options="['O+','O-','A+','A-','B+','B-','AB+','AB-']" span="sm:col-span-2" />
                    <x-select label="Origen Etnico" name="origen_etnico" :value="$item?->origen_etnico" :options="['Ninguno','Indigena','Afrocolombiano','Raizal','Palenquero','ROM']" span="sm:col-span-2" />
                    <x-location-select
                        departamento-name="departamento_nacimiento_id" ciudad-name="ciudad_nacimiento_id"
                        departamento-label="Depto. Nacimiento" ciudad-label="Ciudad Nacimiento"
                        :departamento-value="$item?->departamento_nacimiento_id" :ciudad-value="$item?->ciudad_nacimiento_id"
                        :departamentos="$departamentos" />
                </div>
            </div>

            {{-- Tab: Contacto --}}
            <div x-show="tab === 'contacto'" x-cloak class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-sm font-semibold text-gray-900">Informacion de Contacto</h3></div>
                <div class="px-6 py-5 grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-6">
                    <x-input label="Direccion" name="direccion" :value="$item?->direccion" span="sm:col-span-4" />
                    <x-input label="Barrio" name="barrio" :value="$item?->barrio" span="sm:col-span-2" />
                    <x-location-select
                        departamento-name="departamento_domicilio_id" ciudad-name="ciudad_domicilio_id"
                        departamento-label="Depto. Domicilio" ciudad-label="Ciudad Domicilio"
                        :departamento-value="$item?->departamento_domicilio_id" :ciudad-value="$item?->ciudad_domicilio_id"
                        :departamentos="$departamentos" />
                    <x-input label="Email" name="email" type="email" :value="$item?->email" span="sm:col-span-3" />
                    <x-input label="Telefono Fijo" name="telefono" :value="$item?->telefono" span="sm:col-span-1.5" />
                    <x-input label="Celular" name="telefono_movil" :value="$item?->telefono_movil" span="sm:col-span-2" />
                    <x-input label="Contacto Emergencia" name="nombre_contacto_emergencia" :value="$item?->nombre_contacto_emergencia" span="sm:col-span-3" />
                    <x-input label="Tel. Emergencia" name="telefono_contacto_emergencia" :value="$item?->telefono_contacto_emergencia" span="sm:col-span-3" />
                </div>
            </div>

            {{-- Tab: Empleo --}}
            <div x-show="tab === 'empleo'" x-cloak class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-sm font-semibold text-gray-900">Datos de Empleo</h3></div>
                <div class="px-6 py-5 grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-6">
                    <x-input label="Fecha Ingreso" name="fecha_ingreso" type="date" :value="$item?->fecha_ingreso?->format('Y-m-d')" span="sm:col-span-2" />
                    <x-input label="Sucursal" name="sucursal" :value="$item?->sucursal" span="sm:col-span-2" />
                    <x-select label="Profesion" name="profesion_id" :options="$profesiones" :value="$item?->profesion_id" span="sm:col-span-2" />
                    <x-input label="Codigo CIIU" name="codigo_ciiu" :value="$item?->codigo_ciiu" span="sm:col-span-2" />
                    <x-input label="Tarjeta Profesional" name="tarjeta_profesional" :value="$item?->tarjeta_profesional" span="sm:col-span-2" />
                    <x-input label="Talla Pantalon" name="talla_pantalon" :value="$item?->talla_pantalon" span="sm:col-span-2" />
                    <x-input label="Talla Camisa" name="talla_camisa" :value="$item?->talla_camisa" span="sm:col-span-2" />
                    <x-input label="Talla Zapatos" name="talla_zapatos" :value="$item?->talla_zapatos" span="sm:col-span-2" />
                </div>
            </div>

            {{-- Tab: Seguridad Social --}}
            <div x-show="tab === 'seguridad'" x-cloak class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-sm font-semibold text-gray-900">Seguridad Social</h3></div>
                <div class="px-6 py-5 grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-6">
                    <x-select label="EPS" name="eps_id" :options="$eps_list" :value="$item?->eps_id" span="sm:col-span-3" />
                    <x-select label="AFP" name="afp_id" :options="$afp_list" :value="$item?->afp_id" span="sm:col-span-3" />
                    <x-select label="ARL" name="arl_id" :options="$arl_list" :value="$item?->arl_id" span="sm:col-span-3" />
                    <x-select label="Caja Compensacion" name="caja_compensacion_id" :options="$cajas" :value="$item?->caja_compensacion_id" span="sm:col-span-3" />
                    <x-checkbox label="Pensionado" name="pensionado" :checked="$item?->pensionado" span="sm:col-span-2" />
                    <x-checkbox label="Extranjero" name="extranjero" :checked="$item?->extranjero" span="sm:col-span-2" />
                    <x-checkbox label="Discapacitado" name="discapacitado" :checked="$item?->discapacitado" span="sm:col-span-2" />
                </div>
            </div>

            {{-- Tab: Parámetros Nómina --}}
            <div x-show="tab === 'nomina'" x-cloak class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-gray-900">Parametros de Nomina</h3>
                        <x-checkbox label="Heredar parametros de empresa" name="parametros_heredados" :checked="$item?->parametros_heredados ?? true" span="" />
                    </div>
                </div>
                <div class="px-6 py-5 grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-6">
                    <x-checkbox label="Paga SENA" name="paga_sena" :checked="$item?->paga_sena ?? true" span="sm:col-span-2" />
                    <x-checkbox label="Paga ICBF" name="paga_icbf" :checked="$item?->paga_icbf ?? true" span="sm:col-span-2" />
                    <x-checkbox label="Paga Caja" name="paga_caja" :checked="$item?->paga_caja ?? true" span="sm:col-span-2" />
                    <x-checkbox label="Paga Cesantias" name="paga_cesantias" :checked="$item?->paga_cesantias ?? true" span="sm:col-span-2" />
                    <x-checkbox label="Paga Prima" name="paga_prima" :checked="$item?->paga_prima ?? true" span="sm:col-span-2" />
                    <x-checkbox label="Paga Vacaciones" name="paga_vacaciones" :checked="$item?->paga_vacaciones ?? true" span="sm:col-span-2" />
                    <x-checkbox label="Paga Salud" name="paga_salud" :checked="$item?->paga_salud ?? true" span="sm:col-span-2" />
                    <x-checkbox label="Paga Pension" name="paga_pension" :checked="$item?->paga_pension ?? true" span="sm:col-span-2" />
                    <x-checkbox label="Paga Riesgos" name="paga_riesgos" :checked="$item?->paga_riesgos ?? true" span="sm:col-span-2" />
                    <x-checkbox label="Declarante" name="declarante" :checked="$item?->declarante" span="sm:col-span-2" />
                </div>
            </div>

            {{-- Tab: Bancario --}}
            <div x-show="tab === 'bancario'" x-cloak class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-sm font-semibold text-gray-900">Informacion Bancaria</h3></div>
                <div class="px-6 py-5 grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-6">
                    <x-select label="Banco" name="banco_id" :options="$bancos" :value="$item?->banco_id" span="sm:col-span-3" />
                    <x-select label="Tipo Cuenta" name="tipo_cuenta_bancaria" :value="$item?->tipo_cuenta_bancaria" :options="['Ahorros','Corriente']" span="sm:col-span-2" />
                    <x-input label="Numero Cuenta" name="cuenta_bancaria" :value="$item?->cuenta_bancaria" span="sm:col-span-3" />
                </div>
            </div>

            {{-- Tab: Documentos (checklist) --}}
            <div x-show="tab === 'documentos'" x-cloak class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-sm font-semibold text-gray-900">Checklist de Documentos</h3></div>
                <div class="px-6 py-5 grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-6">
                    <x-checkbox label="Formato HV" name="check_formato_hv" :checked="$item?->check_formato_hv" span="sm:col-span-2" />
                    <x-checkbox label="Titulo Profesional" name="check_titulo_profesional" :checked="$item?->check_titulo_profesional" span="sm:col-span-2" />
                    <x-checkbox label="Tarjeta Profesional" name="check_tarjeta_profesional" :checked="$item?->check_tarjeta_profesional" span="sm:col-span-2" />
                    <x-checkbox label="Cedula 150%" name="check_cedula_150" :checked="$item?->check_cedula_150" span="sm:col-span-2" />
                    <x-checkbox label="Cursos" name="check_cursos" :checked="$item?->check_cursos" span="sm:col-span-2" />
                    <x-checkbox label="Experiencia Certificada" name="check_experiencia_certificada" :checked="$item?->check_experiencia_certificada" span="sm:col-span-2" />
                    <x-checkbox label="Antec. Contraloria" name="check_antecedentes_contraloria" :checked="$item?->check_antecedentes_contraloria" span="sm:col-span-2" />
                    <x-checkbox label="Antec. Procuraduria" name="check_antecedentes_procuraduria" :checked="$item?->check_antecedentes_procuraduria" span="sm:col-span-2" />
                    <x-checkbox label="Carnet Vacunas" name="check_carnet_vacunas" :checked="$item?->check_carnet_vacunas" span="sm:col-span-2" />
                    <x-checkbox label="Cert. Pension/Salud" name="check_certificado_pension_salud" :checked="$item?->check_certificado_pension_salud" span="sm:col-span-2" />
                    <x-checkbox label="Pasado Judicial" name="check_pasado_judicial" :checked="$item?->check_pasado_judicial" span="sm:col-span-2" />
                    <x-checkbox label="HV CD" name="check_hv_cd" :checked="$item?->check_hv_cd" span="sm:col-span-2" />
                    <x-checkbox label="Libreta Militar" name="check_libreta_militar" :checked="$item?->check_libreta_militar" span="sm:col-span-2" />
                </div>
            </div>

            {{-- Botones --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('clientes.asociados.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancelar</a>
                <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Guardar</button>
            </div>
        </div>
    </form>
@endsection

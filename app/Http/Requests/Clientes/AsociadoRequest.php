<?php

namespace App\Http\Requests\Clientes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AsociadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('asociado');

        return [
            // Identificación
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'documento' => ['required', 'string', 'max:20', Rule::unique('asociados', 'documento')->ignore($id)->where('empresa_cliente_id', session('empresa_cliente_id'))],
            'tipo_documento_id' => ['required', 'exists:tipos_documentos,id'],
            'fecha_expedicion' => ['nullable', 'date'],
            'departamento_expedicion_id' => ['nullable', 'exists:departamentos,id'],
            'ciudad_expedicion_id' => ['nullable', 'exists:ciudades,id'],
            // Personal
            'fecha_nacimiento' => ['nullable', 'date'],
            'genero' => ['nullable', 'string', 'max:20'],
            'estado_civil' => ['nullable', 'string', 'max:30'],
            'nivel_escolar' => ['nullable', 'string', 'max:50'],
            'tipo_sangre' => ['nullable', 'string', 'max:10'],
            'origen_etnico' => ['nullable', 'string', 'max:50'],
            // Contacto
            'direccion' => ['nullable', 'string', 'max:250'],
            'barrio' => ['nullable', 'string', 'max:100'],
            'departamento_domicilio_id' => ['nullable', 'exists:departamentos,id'],
            'ciudad_domicilio_id' => ['nullable', 'exists:ciudades,id'],
            'email' => ['nullable', 'email', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'telefono_movil' => ['nullable', 'string', 'max:30'],
            'nombre_contacto_emergencia' => ['nullable', 'string', 'max:150'],
            'telefono_contacto_emergencia' => ['nullable', 'string', 'max:30'],
            // Empleo
            'fecha_ingreso' => ['nullable', 'date'],
            'sucursal' => ['nullable', 'string', 'max:100'],
            'profesion_id' => ['nullable', 'exists:profesiones,id'],
            // Seguridad social
            'eps_id' => ['nullable', 'exists:eps,id'],
            'afp_id' => ['nullable', 'exists:afps,id'],
            'arl_id' => ['nullable', 'exists:arls,id'],
            'caja_compensacion_id' => ['nullable', 'exists:cajas_compensacion,id'],
            'banco_id' => ['nullable', 'exists:bancos,id'],
            'tipo_cuenta_bancaria' => ['nullable', 'string', 'max:20'],
            'cuenta_bancaria' => ['nullable', 'string', 'max:30'],
            // Parámetros nómina (booleans)
            'paga_sena' => ['boolean'], 'paga_icbf' => ['boolean'], 'paga_caja' => ['boolean'],
            'paga_cesantias' => ['boolean'], 'paga_prima' => ['boolean'], 'paga_vacaciones' => ['boolean'],
            'paga_salud' => ['boolean'], 'paga_pension' => ['boolean'], 'paga_riesgos' => ['boolean'],
            'parametros_heredados' => ['boolean'],
            // Checks
            'check_formato_hv' => ['boolean'], 'check_titulo_profesional' => ['boolean'],
            'check_cedula_150' => ['boolean'], 'check_pasado_judicial' => ['boolean'],
            'check_libreta_militar' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.required' => 'El nombre es obligatorio.',
            'apellidos.required' => 'El apellido es obligatorio.',
            'documento.required' => 'El documento es obligatorio.',
            'documento.unique' => 'Ya existe un trabajador con este documento en la empresa.',
            'tipo_documento_id.required' => 'El tipo de documento es obligatorio.',
        ];
    }
}
